<?php

namespace App\Cod\Products;

use App\Cod\Products\Exceptions\ProductImageException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Webkul\Attribute\Repositories\AttributeFamilyRepository;
use Webkul\Attribute\Repositories\AttributeRepository;
use Webkul\Core\Rules\Slug;
use Webkul\Inventory\Repositories\InventorySourceRepository;
use Webkul\Product\Contracts\Product;
use Webkul\Product\Repositories\ProductAttributeValueRepository;
use Webkul\Product\Repositories\ProductImageRepository;
use Webkul\Product\Repositories\ProductInventoryRepository;
use Webkul\Product\Repositories\ProductRepository;

/**
 * Shared domain logic of the COD product API.
 *
 * Endpoints (see routes/api.php and the Api controllers):
 *   POST /api/cod/products       — create a simple product (inactive
 *                                  by default, nothing is published
 *                                  without Simo's approval).
 *   POST /api/cod/products/{id}  — update one product's per-locale
 *                                  content and/or stock, and/or append
 *                                  images (append-only, never removes).
 *
 * How Bagisto stores product content (there is no product_translations
 * table): every translatable field is an EAV attribute value in
 * `product_attribute_values`, keyed by product + attribute + channel +
 * locale. This service writes through
 * ProductAttributeValueRepository::saveValues() — the same method the
 * admin edit form uses — so only the fields actually provided are
 * touched and nothing else (price, categories, images, …) is wiped.
 * After the writes it dispatches the same `catalog.product.*` events
 * the admin controllers dispatch, so the product_flat index is
 * refreshed synchronously by the Product listener.
 *
 * Auth: one secret key, stored in the admin settings
 * (general.cod_system.settings.product_secret_key, Admin →
 * Configuration → General → COD System → Product Secret Key), sent as
 * the X-COD-Product-Key header or a Bearer token — the same approach
 * as the COD orders import key. The key is never hard-coded and never
 * logged; generate/rotate it with `php artisan
 * cod:generate-product-key`.
 */
class ProductApiService
{
    /**
     * Admin config code of the product API secret key.
     */
    public const CONFIG_KEY = 'general.cod_system.settings.product_secret_key';

    /**
     * Request header carrying the secret key.
     */
    public const HEADER = 'X-COD-Product-Key';

    /**
     * Per-locale fields the API may write. Price, categories and
     * status are handled separately (create only) and are never
     * touched by the update endpoint; images are attached on create
     * and appended (never removed) on update via appendImages().
     */
    public const LOCALE_FIELDS = [
        'name',
        'url_key',
        'short_description',
        'description',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    /**
     * Extra attribute codes written on create (price is global,
     * status is per channel).
     */
    public const CREATE_EXTRA_FIELDS = ['price', 'status'];

    /**
     * Slugs the storefront reserves (same list as the admin's
     * ProductCategoryUniqueSlug rule).
     */
    public const RESERVED_SLUGS = ['categories'];

    /**
     * Image limits for the create endpoint.
     */
    public const MAX_IMAGES = 10;

    public const MAX_IMAGE_BYTES = 5242880; // 5 MB

    public function __construct(
        protected ProductRepository $products,
        protected ProductAttributeValueRepository $attributeValues,
        protected ProductInventoryRepository $inventories,
        protected ProductImageRepository $images,
        protected AttributeRepository $attributes,
        protected AttributeFamilyRepository $families,
        protected InventorySourceRepository $sources,
    ) {}

    /**
     * Secret key of the product API, from the admin settings.
     */
    public function getSecretKey(): ?string
    {
        $key = core()->getConfigData(self::CONFIG_KEY);

        return $key ? (string) $key : null;
    }

    /**
     * Constant-time check of the key the caller provided (header or
     * Bearer token). False when no key is configured.
     */
    public function isAuthorized(?string $provided): bool
    {
        $configured = $this->getSecretKey();

        return ! empty($configured)
            && ! empty($provided)
            && hash_equals($configured, $provided);
    }

    /**
     * Find a product by id, or null when it does not exist.
     */
    public function findProduct(int $id): ?Product
    {
        try {
            return $this->products->find($id);
        } catch (ModelNotFoundException) {
            return null;
        }
    }

    /**
     * Locale codes configured in the store (fr, ar, en, …).
     */
    public function allowedLocaleCodes(): array
    {
        return core()->getAllLocales()->pluck('code')->all();
    }

    /**
     * Default locale of the default channel (the locale whose name is
     * required when creating a product).
     */
    public function defaultLocaleCode(): string
    {
        return core()->getDefaultLocaleCodeFromDefaultChannel();
    }

    /**
     * Default channel code (content is written for this channel).
     */
    public function defaultChannelCode(): ?string
    {
        return core()->getDefaultChannelCode();
    }

    /**
     * The EAV attributes the API may write, by code.
     */
    public function editableAttributes(): Collection
    {
        return $this->attributes->findWhereIn(
            'code',
            array_merge(self::LOCALE_FIELDS, self::CREATE_EXTRA_FIELDS)
        );
    }

    /**
     * Validate the `locales` payload shared by both endpoints.
     *
     * Returns errors keyed like `locales.fr.url_key` (empty array =
     * valid). Checks: unknown locale codes, empty locale blocks, and
     * url_key collisions with another product in the same locale.
     * Name duplication is checked separately on create
     * (findDuplicateName) and is not enforced on update.
     */
    public function validateLocales(array $locales, ?int $excludeProductId = null): array
    {
        $errors = [];
        $allowed = $this->allowedLocaleCodes();

        foreach ($locales as $locale => $fields) {
            if (! in_array($locale, $allowed, true)) {
                $errors["locales.{$locale}"] = ["Unknown locale '{$locale}'. Allowed: ".implode(', ', $allowed).'.'];

                continue;
            }

            if (! is_array($fields)) {
                $errors["locales.{$locale}"] = ['Each locale must be an object of fields.'];

                continue;
            }

            $provided = array_intersect_key($fields, array_flip(self::LOCALE_FIELDS));

            if (empty($provided)) {
                $errors["locales.{$locale}"] = ['Provide at least one field (name, url_key, short_description, description, meta_title, meta_description, meta_keywords).'];

                continue;
            }

            if (
                isset($fields['url_key'])
                && $fields['url_key'] !== ''
                && $this->isUrlKeyTaken($fields['url_key'], $locale, $excludeProductId)
            ) {
                $errors["locales.{$locale}.url_key"] = ["The url_key '{$fields['url_key']}' is already used by another product in locale '{$locale}'."];
            }
        }

        return $errors;
    }

    /**
     * Is this url_key already used by another product in this locale?
     * url_key is a per-locale attribute (value_per_channel = 0), so
     * the check is scoped by locale only. Reserved slugs are treated
     * as taken.
     */
    public function isUrlKeyTaken(string $slug, string $locale, ?int $excludeProductId = null): bool
    {
        if (in_array($slug, self::RESERVED_SLUGS, true)) {
            return true;
        }

        $attribute = $this->attributes->findOneByField('code', 'url_key');

        if (! $attribute) {
            return false;
        }

        return DB::table('product_attribute_values')
            ->where('attribute_id', $attribute->id)
            ->where('locale', $locale)
            ->where('text_value', $slug)
            ->when($excludeProductId, fn ($query) => $query->where('product_id', '!=', $excludeProductId))
            ->exists();
    }

    /**
     * Find a product that already uses this name in this locale
     * (the duplicate guard for the create endpoint). Returns
     * ['id' => …, 'sku' => …] or null.
     */
    public function findDuplicateName(string $name, string $locale, ?int $excludeProductId = null): ?array
    {
        $attribute = $this->attributes->findOneByField('code', 'name');

        if (! $attribute) {
            return null;
        }

        $row = DB::table('product_attribute_values as pav')
            ->join('products', 'products.id', '=', 'pav.product_id')
            ->where('pav.attribute_id', $attribute->id)
            ->where('pav.locale', $locale)
            ->where('pav.text_value', $name)
            ->when($excludeProductId, fn ($query) => $query->where('pav.product_id', '!=', $excludeProductId))
            ->select('products.id', 'products.sku')
            ->first();

        return $row ? ['id' => $row->id, 'sku' => $row->sku] : null;
    }

    /**
     * Resolve the url_key to store for a locale: the provided one when
     * given, otherwise a slug of the name. Non-Latin names slug to an
     * empty string, so fall back to the SKU, then to product-{id}.
     * Collisions get a -2, -3, … suffix.
     */
    public function resolveUrlKey(?string $provided, string $name, string $locale, Product $product): string
    {
        if ($provided !== null && $provided !== '') {
            return $provided;
        }

        $base = Str::slug($name);

        if ($base === '') {
            $base = Str::slug($product->sku);
        }

        if ($base === '') {
            $base = 'product-'.$product->id;
        }

        $slug = $base;
        $suffix = 2;

        while ($this->isUrlKeyTaken($slug, $locale, $product->id)) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /**
     * Update one product's per-locale content and/or stock. Only the
     * fields present in $locales are written; anything not sent is
     * left untouched. Images are appended separately via
     * appendImages(). Returns the changed fields, e.g.
     * ['locales' => ['fr' => ['name']], 'stock' => [...]].
     */
    public function updateProduct(Product $product, array $locales, ?int $stock): array
    {
        $updated = [];

        Event::dispatch('catalog.product.update.before', $product->id);

        DB::transaction(function () use ($product, $locales, $stock, &$updated) {
            $updated['locales'] = $this->saveLocales($product, $locales);

            if ($stock !== null) {
                $updated['stock'] = $this->saveStock($product, $stock);
            }
        });

        $product->refresh();

        Event::dispatch('catalog.product.update.after', $product);

        return array_filter($updated);
    }

    /**
     * Append images to an existing product, from remote URLs.
     *
     * Append-only: existing images are NEVER removed (Bagisto's
     * ProductMediaRepository::upload() deletes any previous image
     * not passed back in the files list, so the existing image ids
     * are passed back as kept entries). A URL whose image is already
     * attached is skipped — the store keeps no source URL, so the
     * match is by content: the candidate is re-encoded to webp the
     * same way the upload does, and its hash is compared with the
     * stored files. That makes the call idempotent: re-running it
     * adds nothing twice.
     *
     * @param  string[]  $imageUrls  Remote https URLs to append.
     * @param  bool  $partial  When true (artisan backfill), one URL
     *                         that fails to download is recorded and
     *                         the rest still upload; when false (API
     *                         endpoint), the first failure aborts the
     *                         whole call with ProductImageException.
     * @return array{added: int, skipped_already_attached: int, failed: array, total_images: int}
     *
     * @throws ProductImageException
     */
    public function appendImages(Product $product, array $imageUrls, bool $partial = false): array
    {
        $urls = array_values(array_unique(array_filter(array_map(
            fn ($url) => is_string($url) ? trim($url) : '',
            $imageUrls
        ))));

        $existing = $product->images()->orderBy('position')->get(['id', 'path']);

        if (count($existing) + count($urls) > self::MAX_IMAGES) {
            throw new ProductImageException('At most '.self::MAX_IMAGES.' images are allowed per product.');
        }

        $hashes = $this->existingImageHashes($existing);
        $newFiles = [];
        $skipped = 0;
        $failed = [];

        foreach ($urls as $url) {
            try {
                $file = $this->downloadImage($url);
            } catch (ProductImageException $e) {
                if (! $partial) {
                    throw $e;
                }

                $failed[] = ['url' => $url, 'error' => $e->getMessage()];

                continue;
            }

            $hash = md5((string) image_manager()->read($file)->encodeByExtension('webp'));

            if (in_array($hash, $hashes, true)) {
                $skipped++;

                continue;
            }

            $hashes[] = $hash;
            $newFiles[] = $file;
        }

        if (! empty($newFiles)) {
            Event::dispatch('catalog.product.update.before', $product->id);

            $files = [];

            foreach ($existing as $image) {
                $files[$image->id] = $image->id;
            }

            foreach ($newFiles as $file) {
                $files[] = $file;
            }

            DB::transaction(function () use ($files, $product) {
                $this->images->upload(['images' => ['files' => $files]], $product, 'images');
            });

            $product->refresh();

            Event::dispatch('catalog.product.update.after', $product);
        }

        return [
            'added' => count($newFiles),
            'skipped_already_attached' => $skipped,
            'failed' => $failed,
            'total_images' => count($existing) + count($newFiles),
        ];
    }

    /**
     * Content hashes of a product's stored images, for the
     * append-images dedupe: each stored file is a webp re-encode of
     * its source, so the hash is of the stored bytes. A file that
     * can no longer be read contributes no hash.
     */
    protected function existingImageHashes(Collection $images): array
    {
        $hashes = [];

        foreach ($images as $image) {
            try {
                $contents = Storage::get($image->path);
            } catch (\Throwable) {
                continue;
            }

            if ($contents !== false && $contents !== null) {
                $hashes[] = md5($contents);
            }
        }

        return $hashes;
    }

    /**
     * Create a simple product from validated data. The product is
     * created inactive (status 0) unless $data['status'] says
     * otherwise, so nothing is published without approval. Returns
     * the product plus the changed-fields map.
     *
     * $data: sku, price, stock (optional), status (optional),
     * categories (optional ids), locales (per-locale fields).
     * $imageFiles: already downloaded/validated UploadedFile objects
     * (see collectImageFiles) — stored after the product row exists.
     */
    public function createProduct(array $data, array $imageFiles = []): array
    {
        Event::dispatch('catalog.product.create.before');

        $result = DB::transaction(function () use ($data, $imageFiles) {
            $product = $this->products->create([
                'type' => 'simple',
                'attribute_family_id' => $this->defaultAttributeFamilyId(),
                'sku' => $data['sku'],
            ]);

            $updatedLocales = $this->saveLocales(
                $product,
                $data['locales'],
                [
                    'price' => $data['price'],
                    'status' => (int) ($data['status'] ?? 0),
                ],
                true
            );

            if (! empty($data['categories'])) {
                $product->categories()->sync($data['categories']);
            }

            $stock = $this->saveStock($product, (int) ($data['stock'] ?? 0));

            $imageCount = 0;

            if (! empty($imageFiles)) {
                $this->images->upload(
                    ['images' => ['files' => $imageFiles]],
                    $product,
                    'images'
                );

                $imageCount = count($imageFiles);
            }

            return [
                'product' => $product,
                'locales' => $updatedLocales,
                'stock' => $stock,
                'images' => $imageCount,
            ];
        });

        $product = $result['product']->refresh();

        Event::dispatch('catalog.product.create.after', $product);
        Event::dispatch('catalog.product.update.after', $product);

        $result['product'] = $product;

        return $result;
    }

    /**
     * Create ONE product from a bulk payload item — the exact
     * per-product path of POST /api/cod/products/bulk, shared by the
     * bulk endpoint (CodProductBulkCreateController) and the bundled
     * doshift import command (`jemla:import-doshift`). Any failure
     * is returned as a result entry, never thrown, so a batch (or a
     * command run) continues with the next product.
     *
     * Returns ['sku' => …, 'created' => bool, 'payload' => […]].
     */
    public function createBulkItem(mixed $item): array
    {
        $sku = is_array($item) ? ($item['sku'] ?? null) : null;

        try {
            $validator = Validator::make($item ?? [], $this->bulkItemRules());

            if ($validator->fails()) {
                return $this->bulkFailure($sku, 'The given data was invalid.', $validator->errors()->toArray());
            }

            $validated = $validator->validated();

            $locales = $validated['locales'];
            $defaultLocale = $this->defaultLocaleCode();

            $errors = $this->validateLocales($locales);

            if (empty($locales[$defaultLocale]['name'] ?? null)) {
                $errors["locales.{$defaultLocale}.name"] = ["The name in the default locale ({$defaultLocale}) is required."];
            }

            foreach ($locales as $locale => $fields) {
                if (empty($fields['name'] ?? null)) {
                    $errors["locales.{$locale}.name"] = ['Each provided locale needs a name.'];
                }

                if (! empty($fields['name'])) {
                    $duplicate = $this->findDuplicateName($fields['name'], $locale);

                    if ($duplicate) {
                        $errors["locales.{$locale}.name"] = ["A product with this name already exists in locale '{$locale}': #{$duplicate['id']} (SKU {$duplicate['sku']})."];
                    }
                }
            }

            $imageCount = count($validated['image_urls'] ?? []);

            if ($imageCount > self::MAX_IMAGES) {
                $errors['images'] = ['At most '.self::MAX_IMAGES.' images are allowed per product.'];
            }

            if (! empty($errors)) {
                return $this->bulkFailure($sku, 'The given data was invalid.', $errors);
            }

            try {
                $imageFiles = $this->collectImageFiles(
                    [],
                    $validated['image_urls'] ?? []
                );
            } catch (ProductImageException $e) {
                return $this->bulkFailure($sku, $e->getMessage(), ['images' => [$e->getMessage()]]);
            }

            $result = $this->createProduct($validated, $imageFiles);

            $product = $result['product'];
            $defaultUrlKey = $this->defaultUrlKey($product, $locales, $result['locales']);

            return [
                'sku' => $product->sku,
                'created' => true,
                'payload' => [
                    'product' => [
                        'id' => $product->id,
                        'sku' => $product->sku,
                        'url' => $defaultUrlKey ? $this->productUrl($product, $defaultUrlKey) : null,
                    ],
                ],
            ];
        } catch (\Throwable $e) {
            return $this->bulkFailure($sku, $e->getMessage());
        }
    }

    /**
     * Per-product validation rules for a bulk payload item —
     * identical to the single-create endpoint, except multipart
     * `images[]` is not accepted in bulk (JSON only, `image_urls`).
     */
    public function bulkItemRules(): array
    {
        return [
            'sku' => ['required', 'string', 'max:255', new Slug, Rule::unique('products', 'sku')],
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:categories,id',
            'locales' => 'required|array',
            'locales.*' => 'array',
            'locales.*.name' => 'nullable|string|min:1|max:255',
            'locales.*.url_key' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'locales.*.short_description' => 'nullable|string',
            'locales.*.description' => 'nullable|string',
            'locales.*.meta_title' => 'nullable|string|max:255',
            'locales.*.meta_description' => 'nullable|string',
            'locales.*.meta_keywords' => 'nullable|string|max:255',
            'image_urls' => 'nullable|array|max:'.self::MAX_IMAGES,
            'image_urls.*' => ['string', 'url', 'regex:/^https?:\/\//i'],
        ];
    }

    /**
     * Failure result entry for one product of a bulk import.
     */
    protected function bulkFailure(?string $sku, string $message, array $errors = []): array
    {
        $payload = ['error' => $message];

        if (! empty($errors)) {
            $payload['errors'] = $errors;
        }

        return [
            'sku' => $sku,
            'created' => false,
            'payload' => $payload,
        ];
    }

    /**
     * The url_key stored for the default locale (for the response
     * URL). It was generated by the service when not provided, so
     * read it back from the database.
     */
    protected function defaultUrlKey(Product $product, array $locales, array $writtenLocales): ?string
    {
        $defaultLocale = $this->defaultLocaleCode();

        if (! empty($locales[$defaultLocale]['url_key'])) {
            return $locales[$defaultLocale]['url_key'];
        }

        if (! in_array('url_key', $writtenLocales[$defaultLocale] ?? [], true)) {
            return null;
        }

        return DB::table('product_attribute_values as pav')
            ->join('attributes', 'attributes.id', '=', 'pav.attribute_id')
            ->where('pav.product_id', $product->id)
            ->where('pav.locale', $defaultLocale)
            ->where('attributes.code', 'url_key')
            ->value('pav.text_value');
    }

    /**
     * Write the per-locale fields of $locales through saveValues().
     * $extra (price/status on create) is merged into the default
     * locale's data only. When $generateUrlKeys is true (create),
     * a missing url_key is generated from the name. Returns the
     * written field names per locale.
     */
    protected function saveLocales(Product $product, array $locales, array $extra = [], bool $generateUrlKeys = false): array
    {
        $written = [];
        // Only attributes actually provided may be written. On update
        // $extra is empty, so `status` must NOT be in the list:
        // saveValues() normalises a missing boolean to false, which
        // silently deactivated every product on every update. On create
        // $extra carries price + status, so they stay included there.
        $attributes = $this->attributes->findWhereIn(
            'code',
            array_merge(self::LOCALE_FIELDS, array_keys($extra))
        );
        $channel = $this->defaultChannelCode();
        $defaultLocale = $this->defaultLocaleCode();

        foreach ($locales as $locale => $fields) {
            $fields = array_intersect_key($fields, array_flip(self::LOCALE_FIELDS));

            if ($generateUrlKeys && ! empty($fields['name']) && empty($fields['url_key'])) {
                $fields['url_key'] = $this->resolveUrlKey(null, $fields['name'], $locale, $product);
            }

            if (empty($fields) && empty($extra)) {
                continue;
            }

            $data = array_merge($fields, [
                'locale' => $locale,
                'channel' => $channel,
            ]);

            if ($locale === $defaultLocale && ! empty($extra)) {
                $data = array_merge($data, $extra);
            }

            // saveValues() reads the product's loaded attribute_values
            // collection: reload it so rows written for a previous
            // locale are seen, never inserted twice.
            $product->refresh();

            $this->attributeValues->saveValues($data, $product, $attributes);

            $written[$locale] = array_values(array_unique(array_merge(
                array_keys($fields),
                $locale === $defaultLocale ? array_keys($extra) : []
            )));
        }

        return $written;
    }

    /**
     * Set the stock quantity on the product's inventory source: the
     * source the product already stocks on, otherwise the store's
     * default source. Returns the source id and qty.
     */
    public function saveStock(Product $product, int $qty): array
    {
        $sourceId = $this->resolveInventorySourceId($product);

        $this->inventories->saveInventories([
            'inventories' => [$sourceId => $qty],
        ], $product);

        return ['inventory_source_id' => $sourceId, 'qty' => $qty];
    }

    /**
     * Inventory source a stock write targets: the product's existing
     * source when it has exactly one, otherwise the default source.
     */
    public function resolveInventorySourceId(Product $product): int
    {
        $existing = DB::table('product_inventories')
            ->where('product_id', $product->id)
            ->orderBy('inventory_source_id')
            ->pluck('inventory_source_id');

        if ($existing->count() === 1) {
            return (int) $existing->first();
        }

        $default = $this->sources->findByField('code', 'default')->first();

        if ($default) {
            return (int) $default->id;
        }

        $first = $this->sources->all()->sortBy('id')->first();

        if (! $first) {
            throw new \RuntimeException('No inventory source is configured.');
        }

        return (int) $first->id;
    }

    /**
     * Default attribute family (code "default") for new products.
     */
    public function defaultAttributeFamilyId(): int
    {
        $family = $this->families->findOneByField('code', 'default')
            ?? $this->families->all()->sortBy('id')->first();

        if (! $family) {
            throw new \RuntimeException('No attribute family is configured.');
        }

        return (int) $family->id;
    }

    /**
     * Turn the request's images into usable UploadedFile objects:
     * uploaded files are validated as readable images, remote URLs
     * are downloaded first (fail fast, before anything is created).
     *
     * @param  UploadedFile[]  $uploaded
     * @param  string[]  $urls
     * @return UploadedFile[]
     *
     * @throws ProductImageException
     */
    public function collectImageFiles(array $uploaded, array $urls): array
    {
        if (count($uploaded) + count($urls) > self::MAX_IMAGES) {
            throw new ProductImageException('At most '.self::MAX_IMAGES.' images are allowed per product.');
        }

        $files = [];

        foreach ($uploaded as $file) {
            $this->assertReadableImage($file);
            $files[] = $file;
        }

        foreach ($urls as $url) {
            $files[] = $this->downloadImage($url);
        }

        return $files;
    }

    /**
     * Download one image URL into a temporary UploadedFile.
     *
     * @throws ProductImageException
     */
    protected function downloadImage(string $url): UploadedFile
    {
        // M30: the URL comes from an API caller — never fetch a
        // private / internal address (SSRF: 169.254.169.254, localhost,
        // the LAN, Tailscale). Only http(s) URLs whose host resolves
        // to public IPs are fetched, and redirects are followed
        // manually so a redirect to an internal address is refused too.
        $currentUrl = $url;
        $response = null;

        for ($hop = 0; $hop < 4; $hop++) {
            if (! $this->isPublicImageUrl($currentUrl)) {
                throw new ProductImageException("URL {$url} is not allowed: only public http(s) image URLs may be downloaded.");
            }

            try {
                $response = Http::timeout(20)->withoutRedirecting()->get($currentUrl);
            } catch (\Throwable $e) {
                throw new ProductImageException("Could not download image from {$url}: {$e->getMessage()}");
            }

            if (in_array($response->status(), [301, 302, 303, 307, 308], true) && $response->header('Location')) {
                $location = $response->header('Location');

                // A relative redirect resolves against the current URL.
                if (! str_starts_with(strtolower($location), 'http')) {
                    $parts = parse_url($currentUrl);
                    $location = ($parts['scheme'] ?? 'https').'://'.($parts['host'] ?? '').$location;
                }

                $currentUrl = $location;

                continue;
            }

            break;
        }

        if ($response === null || in_array($response->status(), [301, 302, 303, 307, 308], true)) {
            throw new ProductImageException("Could not download image from {$url}: too many redirects.");
        }

        if (! $response->successful()) {
            throw new ProductImageException("Could not download image from {$url} (HTTP {$response->status()}).");
        }

        $contentType = strtolower($response->header('Content-Type', ''));

        if (! str_starts_with($contentType, 'image/')) {
            throw new ProductImageException("URL {$url} did not return an image (Content-Type: {$contentType}).");
        }

        $body = $response->body();

        if (strlen($body) > self::MAX_IMAGE_BYTES) {
            throw new ProductImageException("Image from {$url} exceeds the 5 MB limit.");
        }

        $extension = match ($contentType) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/bmp' => 'bmp',
            default => strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION)) ?: 'jpg',
        };

        $tmpPath = tempnam(sys_get_temp_dir(), 'cod-product-');

        file_put_contents($tmpPath, $body);

        $file = new UploadedFile($tmpPath, 'image-'.Str::random(8).'.'.$extension, $contentType, null, true);

        $this->assertReadableImage($file);

        return $file;
    }

    /**
     * Whether an image URL is safe to fetch (M30): http(s) only, and
     * every IP the host resolves to must be public — private,
     * loopback, link-local and reserved ranges are refused, so the
     * URL cannot reach the metadata service, localhost or the LAN.
     * A host that does not resolve is refused too.
     */
    protected function isPublicImageUrl(string $url): bool
    {
        $parts = parse_url($url);

        if (! is_array($parts) || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) {
            return false;
        }

        $host = $parts['host'] ?? '';

        if ($host === '') {
            return false;
        }

        $ips = gethostbynamel($host);

        if ($ips === false || $ips === []) {
            return false;
        }

        foreach ($ips as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return false;
            }
        }

        return true;
    }

    /**
     * The file must be a readable image (same check Bagisto's media
     * upload performs when it re-encodes to webp).
     *
     * @throws ProductImageException
     */
    protected function assertReadableImage(UploadedFile $file): void
    {
        try {
            image_manager()->read($file);
        } catch (\Throwable) {
            throw new ProductImageException("File '{$file->getClientOriginalName()}' is not a readable image.");
        }
    }

    /**
     * Public storefront URL of a product from its default-locale
     * url_key.
     */
    public function productUrl(Product $product, string $urlKey): string
    {
        return url('/'.$urlKey);
    }
}
