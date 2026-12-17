<?php

namespace Simo\JemlaMerchantFeed\Services;

use Illuminate\Support\Facades\DB;

/**
 * Builds the Google Merchant Center product feed (RSS 2.0 with the
 * g: namespace) from the real catalogue.
 *
 * Source rows are the default-locale product_flat entries that are
 * active, individually visible and not variants — the same set the
 * dynamic sitemap publishes. Prices, stock, images and brand come
 * from the database as-is; nothing is invented:
 *
 * - a product missing a required field (title, description, price,
 *   image, url_key) is skipped and counted by reason;
 * - brand is emitted only when the product really has a brand
 *   attribute value, otherwise g:identifier_exists is "no";
 * - google_product_category is left out rather than guessed;
 * - availability follows real inventory: qty > 0 is in_stock, an
 *   inventory record totalling 0 is out_of_stock, and a product with
 *   no inventory record at all is in_stock (the store sells it with
 *   a working buy button, COD sourcing model).
 *
 * Shipping and returns are Merchant Center account settings, not
 * feed fields here, so they are deliberately not emitted.
 */
class MerchantFeedService
{
    /**
     * Generate the feed XML plus inclusion statistics.
     *
     * @return array{xml: string, included: int, skipped: array<string, int>}
     */
    public function build(): array
    {
        $channel = $this->channel();
        $base = rtrim((string) config('app.url'), '/');
        $currency = (string) config('jemla-merchant-feed.currency', 'MAD');
        $maxItems = max(1, (int) config('jemla-merchant-feed.max_items', 20000));

        $included = 0;
        $skipped = [];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">'."\n"
            .'<channel>'."\n"
            .'<title>Jemla En Ligne</title>'."\n"
            .'<link>'.$this->escape($base.'/').'</link>'."\n"
            .'<description>Produits Jemla En Ligne — paiement à la livraison partout au Maroc</description>'."\n";

        $this->productsQuery($channel)
            ->orderBy('product_flat.product_id')
            ->chunk(1000, function ($products) use (&$xml, &$included, &$skipped, $base, $currency, $maxItems) {
                foreach ($products as $product) {
                    if ($included >= $maxItems) {
                        $skipped['over_cap'] = ($skipped['over_cap'] ?? 0) + 1;

                        continue;
                    }

                    $item = $this->item($product, $base, $currency, $reason);

                    if ($item === null) {
                        $skipped[$reason] = ($skipped[$reason] ?? 0) + 1;

                        continue;
                    }

                    $xml .= $item;
                    $included++;
                }
            });

        $xml .= '</channel>'."\n".'</rss>'."\n";

        return ['xml' => $xml, 'included' => $included, 'skipped' => $skipped];
    }

    /**
     * One <item> entry, or null with $reason set when a required
     * field is missing.
     */
    private function item(object $product, string $base, string $currency, ?string &$reason): ?string
    {
        $title = trim((string) $product->name);
        $description = $this->plainText($product->short_description ?: $product->description);
        $price = $product->price !== null ? (float) $product->price : null;
        $image = $this->imageUrl($product->image_path, $base);

        $reason = match (true) {
            $title === '' => 'missing_title',
            $description === '' => 'missing_description',
            $price === null || $price <= 0 => 'missing_price',
            $image === null => 'missing_image',
            default => null,
        };

        if ($reason !== null) {
            return null;
        }

        $special = $this->specialPrice($product, $price);

        $xml = '<item>'."\n"
            .'<g:id>'.$this->escape((string) $product->product_id).'</g:id>'."\n"
            .'<g:title>'.$this->escape(mb_substr($title, 0, 150)).'</g:title>'."\n"
            .'<g:description>'.$this->escape(mb_substr($description, 0, 5000)).'</g:description>'."\n"
            .'<g:link>'.$this->escape($base.'/'.$product->url_key).'</g:link>'."\n"
            .'<g:image_link>'.$this->escape($image).'</g:image_link>'."\n"
            .'<g:availability>'.$this->availability($product).'</g:availability>'."\n"
            .'<g:price>'.$this->money($price, $currency).'</g:price>'."\n";

        if ($special !== null) {
            $xml .= '<g:sale_price>'.$this->money($special, $currency).'</g:sale_price>'."\n";
        }

        $xml .= '<g:condition>new</g:condition>'."\n";

        $brand = trim((string) ($product->brand ?? ''));

        if ($brand !== '') {
            $xml .= '<g:brand>'.$this->escape($brand).'</g:brand>'."\n";
        }

        // No GTIN/MPN is stored for these products, and the internal
        // SKU is not a manufacturer part number, so identifiers are
        // declared absent instead of faked.
        $xml .= '<g:identifier_exists>no</g:identifier_exists>'."\n"
            .'</item>'."\n";

        return $xml;
    }

    /**
     * Active, individually visible products with a url_key, joined
     * with their first image, total inventory qty and brand label.
     */
    private function productsQuery(object $channel)
    {
        $firstImage = DB::table('product_images')
            ->select('product_id', DB::raw('MIN(position) as min_position'))
            ->groupBy('product_id');

        $inventory = DB::table('product_inventories')
            ->select('product_id', DB::raw('SUM(qty) as total_qty'), DB::raw('COUNT(*) as records'))
            ->groupBy('product_id');

        $brandAttributeId = DB::table('attributes')
            ->where('code', 'brand')
            ->value('id');

        return DB::table('product_flat')
            ->leftJoinSub($firstImage, 'first_image', 'first_image.product_id', '=', 'product_flat.product_id')
            ->leftJoin('product_images', function ($join) {
                $join->on('product_images.product_id', '=', 'product_flat.product_id')
                    ->on('product_images.position', '=', 'first_image.min_position');
            })
            ->leftJoinSub($inventory, 'inventory', 'inventory.product_id', '=', 'product_flat.product_id')
            ->leftJoin('product_attribute_values as brand_value', function ($join) use ($brandAttributeId) {
                $join->on('brand_value.product_id', '=', 'product_flat.product_id')
                    ->where('brand_value.attribute_id', '=', $brandAttributeId ?? 0);
            })
            ->leftJoin('attribute_options as brand_option', 'brand_option.id', '=', 'brand_value.integer_value')
            ->leftJoin('attribute_option_translations as brand_label', function ($join) use ($channel) {
                $join->on('brand_label.attribute_option_id', '=', 'brand_option.id')
                    ->where('brand_label.locale', '=', $channel->default_locale);
            })
            ->where('product_flat.channel', $channel->code)
            ->where('product_flat.locale', $channel->default_locale)
            ->where('product_flat.status', 1)
            ->where('product_flat.visible_individually', 1)
            ->whereNotNull('product_flat.url_key')
            ->where('product_flat.url_key', '<>', '')
            ->whereNull('product_flat.parent_id')
            ->select([
                'product_flat.product_id',
                'product_flat.name',
                'product_flat.short_description',
                'product_flat.description',
                'product_flat.url_key',
                'product_flat.price',
                'product_flat.special_price',
                'product_flat.special_price_from',
                'product_flat.special_price_to',
                'product_images.path as image_path',
                'inventory.total_qty',
                'inventory.records as inventory_records',
                DB::raw('COALESCE(brand_label.label, brand_option.admin_name) as brand'),
            ])
            ->distinct();
    }

    /**
     * The store channel with its default locale.
     */
    private function channel(): object
    {
        return DB::table('channels')
            ->join('locales', 'locales.id', '=', 'channels.default_locale_id')
            ->orderBy('channels.id')
            ->first([
                'channels.id',
                'channels.code',
                'locales.code as default_locale',
            ]);
    }

    /**
     * Special price when it is set, lower than the regular price and
     * inside its optional date window.
     */
    private function specialPrice(object $product, float $price): ?float
    {
        if ($product->special_price === null) {
            return null;
        }

        $special = (float) $product->special_price;
        $today = now()->toDateString();

        if ($special <= 0 || $special >= $price) {
            return null;
        }

        if ($product->special_price_from && $today < $product->special_price_from) {
            return null;
        }

        if ($product->special_price_to && $today > $product->special_price_to) {
            return null;
        }

        return $special;
    }

    private function availability(object $product): string
    {
        if ((int) ($product->inventory_records ?? 0) === 0) {
            return 'in_stock';
        }

        return (int) $product->total_qty > 0 ? 'in_stock' : 'out_of_stock';
    }

    private function imageUrl(?string $path, string $base): ?string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return $base.'/storage/'.ltrim($path, '/');
    }

    private function plainText(?string $html): string
    {
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES, 'UTF-8');

        return trim((string) preg_replace('/\s+/', ' ', $text));
    }

    private function money(float $amount, string $currency): string
    {
        return number_format($amount, 2, '.', '').' '.$currency;
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
