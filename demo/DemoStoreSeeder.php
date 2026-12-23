<?php

namespace Database\Seeders;

use App\Models\CodAssignmentRule;
use App\Models\CodCallLog;
use App\Models\CodOrder;
use App\Models\SoukTask;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Webkul\Product\Helpers\Indexers\Flat;
use Webkul\Product\Models\Product;
use Webkul\User\Models\Admin;
use Webkul\User\Models\Role;

/**
 * Public demo store seeder for demo.casajemla.com (Jemla COD showcase).
 *
 * Fake data only: phones 0600000001..15, demo emails, no real WhatsApp,
 * mail or AI. Idempotent — safe to re-run as the nightly reset: demo
 * orders/sellers/payouts/etc. are wiped/recreated, products/theme/users/
 * rules/config are restored to the showcase state (undoes visitor edits).
 * Product images live in storage/app/public/demo-products/{SKU}.jpg
 * (real Jemla catalogue photos, uploaded once — not touched by reset).
 * Guarded by DEMO_STORE=true so it can never run on live.
 */
class DemoStoreSeeder extends Seeder
{
    public const DEMO_PASSWORD = 'demo1234';

    /** SKU suffix => [name ar, name fr, special price, old price|null, qty, category slug] */
    protected array $products = [
        'W8-ULTRA-MAX' => ['ساعة ذكية W8 ألترا ماكس', 'Montre connectée W8 Ultra Max', 230, 259, 25, 'gaming'],
        'EB-20' => ['سماعات بلوتوث EB-20', 'Écouteurs Bluetooth EB-20', 110, 159, 40, 'multimedia'],
        'Z78' => ['سماعات بلوتوث Z78', 'Écouteurs Bluetooth Z78', 199, 249, 0, 'multimedia'],
        'SOUFFLEUR-AIR' => ['منفاخ هواء كهربائي', 'Souffleur d\'Air Électrique', 170, 220, 15, 'maison'],
        'LAMPE-BUREAU' => ['مصباح مكتب LED', 'Lampe de Bureau LED', 125, 189, 30, 'maison'],
        'TONDEUSE-HTC-AT129' => ['ماكينة حلاقة HTC AT-129 مقاومة للماء', 'Tondeuse HTC AT-129 Résistante à l\'Eau', 120, 180, 18, 'maison'],
        'MINI-PROJECTEUR-HD' => ['بروجيكتور صغير ذكي HD واي فاي بلوتوث', 'Mini Projecteur Intelligent HD WiFi Bluetooth', 759, 1099, 12, 'multimedia'],
        'AZATECH-Z1' => ['جهاز استقبال Azatech Z1', 'Récepteur Azatech Z1', 519, 799, 20, 'multimedia'],
        'AZATECH-AZ831BT' => ['مكبر صوت بلوتوث AZATECH AZ-831BT', 'Enceinte Bluetooth AZATECH AZ-831BT', 449, 860, 0, 'multimedia'],
        'WS91' => ['ساعة ذكية WS91', 'Montre Connectée WS91', 285, 349, 0, 'gaming'],
        'BOCAL-CONSERVATION' => ['علبة حفظ محكمة الإغلاق', 'Bocal de Conservation Hermétique', 85, 125, 60, 'maison'],
        'LAMPE-LED-ECRAN' => ['مصباح LED للشاشة', 'Lampe LED pour Écran', 135, 179, 22, 'maison'],
        'MANETTE-PRO' => ['يد تحكم لاسلكية برو للألعاب', 'Manette de Jeu Sans Fil Pro', 249, 329, 35, 'gaming'],
        'CLAVIER-GAMER-RGB' => ['لوحة مفاتيح ميكانيكية RGB للألعاب', 'Clavier Gamer RGB Mécanique', 349, 499, 14, 'gaming'],
        'SOURIS-GAMER-7200' => ['فأرة ألعاب 7200 DPI', 'Souris Gamer 7200 DPI', 149, 199, 45, 'gaming'],
        'CASQUE-GAMER' => ['سماعة رأس للألعاب مع ميكروفون', 'Casque Gamer avec Micro', 299, 399, 0, 'gaming'],
        'TAPIS-SOURIS-XXL' => ['حصيرة فأرة XXL RGB', 'Tapis de Souris XXL RGB', 99, 149, 50, 'gaming'],
        'SUPPORT-PC-VENTILE' => ['حامل مبرد للحاسوب المحمول', 'Support Ventilé pour PC Portable', 179, 249, 16, 'gaming'],
        'WEBCAM-FHD-1080' => ['كاميرا ويب Full HD 1080p', 'Webcam Full HD 1080p', 219, 299, 28, 'multimedia'],
        'MICRO-USB-STUDIO' => ['ميكروفون USB ستوديو', 'Microphone USB Studio', 329, 449, 10, 'multimedia'],
        'T800-ULTRA' => ['ساعة ذكية T800 ألترا', 'Montre Connectée T800 Ultra', 199, 279, 33, 'gaming'],
        'X9-PRO' => ['ساعة ذكية X9 برو', 'Montre Connectée X9 Pro', 259, 359, 0, 'gaming'],
        'AIR-PRO-TWS' => ['سماعات Air Pro TWS', 'Écouteurs Air Pro TWS', 139, 199, 55, 'multimedia'],
        'ECOUTEURS-SPORT-IPX7' => ['سماعات رياضية مقاومة للماء IPX7', 'Écouteurs Sport Étanches IPX7', 159, 219, 26, 'multimedia'],
        'ENCEINTE-WATERPROOF' => ['مكبر صوت محمول مقاوم للماء', 'Enceinte Portable Waterproof', 279, 379, 19, 'multimedia'],
        'BARRE-SON-TV' => ['مكبر صوت للتلفاز بلوتوث', 'Barre de Son TV Bluetooth', 399, 549, 8, 'multimedia'],
        'CASQUE-ANC' => ['سماعة بلوتوث بخاصية عزل الضوضاء ANC', 'Casque Bluetooth ANC', 349, 499, 0, 'multimedia'],
        'CHARGEUR-65W-GAN' => ['شاحن سريع 65W GaN', 'Chargeur Rapide 65W GaN', 129, 179, 70, 'multimedia'],
        'CABLE-USB-C-2M' => ['كابل USB-C مضفر 2 متر', 'Câble USB-C Tressé 2m', 49, 79, 120, 'multimedia'],
        'POWERBANK-20000' => ['باور بانك 20000mAh', 'Power Bank 20000mAh', 199, 279, 42, 'multimedia'],
        'SUPPORT-VOITURE-MAG' => ['حامل هاتف مغناطيسي للسيارة', 'Support Téléphone Voiture Magnétique', 69, 99, 80, 'multimedia'],
        'COQUE-TRANSPARENTE' => ['غطاء شفاف عالمي للهاتف', 'Coque Transparente Universelle', 39, 59, 150, 'multimedia'],
        'SELFIE-STICK-TREPIED' => ['عصا سيلفي مع حامل ثلاثي', 'Selfie Stick avec Trépied', 89, 129, 0, 'multimedia'],
        'VENTILATEUR-USB' => ['مروحة USB صغيرة محمولة', 'Mini Ventilateur USB Portable', 59, 89, 65, 'maison'],
        'ASPIRATEUR-ROBOT' => ['مكنسة روبوت ذكية', 'Aspirateur Robot Intelligent', 1499, 1999, 6, 'maison'],
        'FRITEUSE-AIR-5L' => ['مقلاة هوائية 5 لتر', 'Friteuse à Air 5L', 599, 799, 11, 'maison'],
        'MIXEUR-PORTABLE' => ['خلاط محمول قابل للشحن', 'Mixeur Portable Rechargeable', 149, 199, 38, 'maison'],
        'BALANCE-CUISINE' => ['ميزان مطبخ رقمي', 'Balance de Cuisine Digitale', 99, 139, 44, 'maison'],
        'LAMPE-SOLAIRE' => ['مصباح شمسي للخارج', 'Lampe Solaire Extérieur', 119, 169, 0, 'maison'],
        'HUMIDIFICATEUR-AIR' => ['مرطب هواء بالموجات فوق الصوتية', 'Humidificateur d\'Air Ultrasonique', 179, 249, 21, 'maison'],
        'BROSSE-NETTOYANTE' => ['فرشاة تنظيف كهربائية', 'Brosse Électrique Nettoyante', 89, 129, 47, 'maison'],
        'ORGANISATEUR-CABLES' => ['منظم كابلات', 'Organisateur de Câbles', 45, 65, 90, 'maison'],
        'MINI-FRIGO-USB' => ['ثلاجة صغيرة USB 4 لتر', 'Mini Frigo USB 4L', 299, 399, 9, 'maison'],
        'CAMERA-RECUL' => ['كاميرا خلفية للسيارة', 'Caméra de Recul Voiture', 349, 449, 13, 'multimedia'],
        'COMPRESSEUR-VOITURE' => ['ضاغط هواء محمول للسيارة', 'Compresseur d\'Air Portable Voiture', 259, 349, 17, 'maison'],
        'PROJECTEUR-CINEMA' => ['بروجيكتور LED للسينما المنزلية', 'Projecteur LED Cinéma Maison', 899, 1299, 0, 'multimedia'],
        'DRONE-MINI-HD' => ['درون صغير مع كاميرا HD', 'Drone Mini avec Caméra HD', 699, 899, 7, 'gaming'],
        'CONSOLE-RETRO-400' => ['جهاز ألعاب ريترو 400 لعبة', 'Console Rétro 400 Jeux', 329, 449, 24, 'gaming'],
        'KIT-LED-RGB' => ['طقم إضاءة LED RGB', 'Kit LED RGB Ambiance', 109, 159, 58, 'maison'],
        'ASPIRATEUR-TABLE' => ['مكنسة طاولة محمولة', 'Aspirateur de Table Portable', 129, null, 29, 'maison'],
    ];

    protected array $categories = [
        'gaming' => ['الألعاب', 'GAMING', 'W8-ULTRA-MAX'],
        'maison' => ['المنزل', 'MAISON', 'FRITEUSE-AIR-5L'],
        'multimedia' => ['الوسائط المتعددة', 'MULTIMÉDIA', 'MINI-PROJECTEUR-HD'],
        'nos-promos' => ['عروضنا', 'NOS PROMOS', 'AZATECH-AZ831BT'],
    ];

    public function run(): void
    {
        if (! filter_var(env('DEMO_STORE', false), FILTER_VALIDATE_BOOLEAN)) {
            $this->command?->error('DemoStoreSeeder refused: DEMO_STORE=true is not set.');

            return;
        }

        \Illuminate\Database\Eloquent\Model::reguard();

        // Admin datagrid serves base_image via /storage/... — keep symlink.
        if (! file_exists(public_path('storage'))) {
            @symlink(storage_path('app/public'), public_path('storage'));
        }

        $users = $this->seedUsersAndRole();
        $this->seedAssignmentRules($users);
        $this->seedConfig();
        $categoryIds = $this->seedCategories();
        $this->seedProducts($categoryIds);
        $this->seedTheme($categoryIds);
        $this->seedChannel();
        $this->seedOrders($users);
        $this->seedSouk($users);
        $storeOrderIds = $this->seedStoreOrders();
        $this->seedShowcaseExtras($users, $storeOrderIds);

        try {
            \Artisan::call('indexer:index', ['--mode' => ['full']]);
        } catch (\Throwable $e) {
            $this->command?->warn('indexer via Artisan::call failed: '.$e->getMessage());
        }

        $this->command?->info('Demo store seeded: 50 products with images, theme, 15 orders, rules 50/30/20, souk, sellers, demo users.');
    }

    protected function seedUsersAndRole(): array
    {
        // Expanded-but-safe demo access: explore the whole platform,
        // hard blocks stay: configuration/settings, users/roles, API keys
        // (inside configuration), deletes, product create/copy.
        $demoRole = Role::updateOrCreate(
            ['name' => 'Demo'],
            [
                'permission_type' => 'custom',
                'permissions' => [
                    'dashboard',
                    // COD platform
                    'cod', 'cod.orders', 'cod.confirmation', 'cod.assignment',
                    'cod.analytics', 'cod.conversations', 'cod.souk',
                    'cod-orders', 'cod-dispatch', 'cod-companies', 'cod-cash',
                    'pos', 'sellers', 'payouts', 'customers-loyalty', 'sections', 'shops',
                    // Catalog (view + edit demo products, no create/copy/delete)
                    'products', 'catalog', 'catalog.products', 'catalog.products.edit',
                    'catalog.categories', 'catalog.attributes', 'catalog.families',
                    // Sales (view flow)
                    'sales', 'sales.orders', 'sales.orders.view',
                    'sales.invoices', 'sales.invoices.view',
                    'sales.shipments', 'sales.shipments.view',
                    'sales.refunds', 'sales.refunds.view',
                    'sales.transactions', 'sales.transactions.view',
                    // Customers / marketing / reports / CMS (view)
                    'customers', 'customers.customers', 'customers.reviews',
                    'marketing', 'marketing.promotions',
                    'marketing.promotions.cart_rules', 'marketing.promotions.catalog_rules',
                    'coupons', 'reports',
                    'reporting', 'reporting.sales', 'reporting.customers', 'reporting.products',
                    'cms',
                ],
            ]
        );

        $confirmerRole = Role::where('name', 'Confirmer')->firstOrFail();
        $buyerRole = Role::where('name', 'Souk Buyer')->first();
        $controllerRole = Role::where('name', 'Warehouse Controller')->first();

        $defs = [
            'demo' => ['demo@demo.casajemla.com', 'زائر تجريبي', $demoRole->id],
            'sara' => ['sara@demo.casajemla.com', 'Sara (Demo)', $confirmerRole->id],
            'youssef' => ['youssef@demo.casajemla.com', 'Youssef (Demo)', $confirmerRole->id],
            'hamza' => ['hamza@demo.casajemla.com', 'Hamza (Demo)', $confirmerRole->id],
        ];
        if ($buyerRole) {
            $defs['buyer'] = ['buyer@demo.casajemla.com', 'مشتري السوق (Demo)', $buyerRole->id];
        }
        if ($controllerRole) {
            $defs['controller'] = ['controller@demo.casajemla.com', 'مراقب المخزن (Demo)', $controllerRole->id];
        }

        $users = [];
        foreach ($defs as $key => [$email, $name, $roleId]) {
            $users[$key] = Admin::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make(self::DEMO_PASSWORD),
                    'api_token' => Str::random(80),
                    'status' => 1,
                    'role_id' => $roleId,
                ]
            );
        }

        return $users;
    }

    protected function seedAssignmentRules(array $users): void
    {
        // Wipe visitor-created rules, restore Sara 50 / Youssef 30 / Hamza 20 + W8.
        CodAssignmentRule::query()->delete();
        foreach (['sara' => 50, 'youssef' => 30, 'hamza' => 20] as $key => $weight) {
            CodAssignmentRule::create([
                'admin_id' => $users[$key]->id, 'type' => 'percentage',
                'product_sku' => null, 'weight' => $weight,
                'current_weight' => 0, 'is_active' => true,
            ]);
        }
        CodAssignmentRule::create([
            'admin_id' => $users['hamza']->id, 'type' => 'product',
            'product_sku' => 'JEMLA-W8-ULTRA-MAX', 'weight' => 0,
            'current_weight' => 0, 'is_active' => true,
        ]);
    }

    protected function seedConfig(): void
    {
        $config = [
            'general.cod_system.whatsapp.status' => '0',
            'general.cod_system.settings.auto_assignment' => '1',
            'general.cod_system.settings.confirmer_daily_limit' => '50',
            'general.cod_system.settings.import_secret_key' => '',
            'general.cod_system.settings.product_secret_key' => '',
            'general.general.whatsapp.phone_number' => '',
            'general.promotions.settings.status' => '1',
            'general.promotions.settings.free_delivery_threshold' => '300',
            'general.promotions.settings.tier_1_threshold' => '0',
            'general.promotions.settings.tier_2_threshold' => '500',
            'general.promotions.settings.tier_2_max_price' => '50',
            'general.promotions.settings.buy2_status' => '1',
            'general.promotions.settings.buy2_discount_percent' => '19',
            'general.promotions.settings.buy2_group_size' => '3',
            'general.promotions.settings.buy2_max_price' => '150',
            'customer.settings.newsletter.subscription' => '0',
            'catalog.products.compare_option' => '0',
        ];
        foreach ($config as $code => $value) {
            DB::table('core_config')->updateOrInsert(
                ['code' => $code, 'channel_code' => 'default', 'locale_code' => ''],
                ['value' => $value]
            );
        }

        $localized = [
            ['general.content.header_offer.title', 'ar', '🎁 متجر تجريبي — توصيل مجاني ابتداءً من 300 درهم + هدية من 500 درهم'],
            ['general.content.header_offer.title', 'fr', '🎁 Boutique démo — livraison gratuite dès 300 DH + cadeau dès 500 DH'],
            ['general.content.header_offer.redirection_title', 'ar', 'شوف العروض'],
            ['general.content.header_offer.redirection_title', 'fr', 'Voir les promos'],
            ['general.content.footer.copyright_content', 'ar', '© 2026 Jemla COD — متجر تجريبي، جميع الحقوق محفوظة.'],
            ['general.content.footer.copyright_content', 'fr', '© 2026 Jemla COD — boutique de démonstration.'],
        ];
        foreach ($localized as [$code, $locale, $value]) {
            DB::table('core_config')->updateOrInsert(
                ['code' => $code, 'locale_code' => $locale, 'channel_code' => null],
                ['value' => $value]
            );
        }
    }

    protected function seedCategories(): array
    {
        $ids = [];
        foreach ($this->categories as $slug => [$nameAr, $nameFr, $imageSku]) {
            $id = DB::table('category_translations')
                ->where('slug', $slug)->whereIn('locale', ['ar', 'fr', 'en'])
                ->value('category_id');
            if (! $id) {
                continue;
            }
            $ids[$slug] = (int) $id;

            foreach (['ar' => $nameAr, 'fr' => $nameFr, 'en' => $nameFr] as $locale => $name) {
                DB::table('category_translations')->updateOrInsert(
                    ['category_id' => $id, 'locale' => $locale],
                    [
                        'name' => $name, 'slug' => $slug,
                        'description' => $name,
                        'meta_title' => $name.' — Jemla COD Demo',
                        'meta_description' => $name,
                    ]
                );
            }

            DB::table('categories')->where('id', $id)->update([
                'status' => 1,
                'display_mode' => 'products_and_description',
                'logo_path' => 'demo-products/'.$imageSku.'.jpg',
                'banner_path' => 'demo-products/'.$imageSku.'.jpg',
            ]);
        }

        return $ids;
    }

    protected function setAttribute(int $productId, array $attrIds, string $code, mixed $value, ?string $locale = null, ?string $channel = null): void
    {
        $attrId = $attrIds[$code] ?? null;
        if (! $attrId) {
            return;
        }

        $column = match (true) {
            is_bool($value) => 'boolean_value',
            is_int($value) => 'integer_value',
            is_float($value) => 'float_value',
            default => 'text_value',
        };

        $uniqueId = implode('|', array_filter(
            [$locale, $channel, $productId, $attrId],
            fn ($v) => $v !== null && $v !== ''
        ));

        DB::table('product_attribute_values')->updateOrInsert(
            ['unique_id' => $uniqueId],
            [
                'locale' => $locale, 'channel' => $channel,
                'text_value' => null, 'boolean_value' => null,
                'integer_value' => null, 'float_value' => null,
                'datetime_value' => null, 'date_value' => null, 'json_value' => null,
                $column => is_bool($value) ? (int) $value : $value,
                'product_id' => $productId, 'attribute_id' => $attrId,
            ]
        );
    }

    protected function seedProducts(array $categoryIds): void
    {
        $attrIds = DB::table('attributes')->pluck('id', 'code')->all();
        $flat = app(Flat::class);
        $index = 0;

        foreach ($this->products as $suffix => [$nameAr, $nameFr, $special, $old, $qty, $catSlug]) {
            $sku = 'JEMLA-'.$suffix;
            $product = Product::where('sku', $sku)->first();
            if (! $product) {
                continue;
            }
            $pid = $product->id;
            $listPrice = $old && $old > $special ? (float) $old : (float) $special;
            $specialPrice = $old && $old > $special ? (float) $special : null;
            $urlKey = Str::slug($nameFr).'-'.strtolower($suffix);

            foreach (['ar' => $nameAr, 'fr' => $nameFr, 'en' => $nameFr] as $locale => $name) {
                $short = $locale === 'ar'
                    ? $name.' — الدفع عند الاستلام، توصيل لجميع مدن المغرب.'
                    : $name.' — paiement à la livraison, partout au Maroc.';
                $desc = $locale === 'ar'
                    ? '<p><strong>'.$name.'</strong> — منتج تجريبي من منصة Jemla COD. جودة مضمونة، توصيل سريع 24-48 ساعة فالمدن الكبرى، والدفع عند الاستلام بعد ما تعاين الطرد. اطلب دابا وغادي نتصلو بيك للتأكيد قبل الشحن.</p>'
                    : '<p><strong>'.$name.'</strong> — produit de démonstration Jemla COD. Livraison rapide 24-48h dans les grandes villes, paiement à la livraison après inspection du colis. Commandez, on vous appelle pour confirmer avant l\'expédition.</p>';

                $this->setAttribute($pid, $attrIds, 'name', $name, $locale);
                $this->setAttribute($pid, $attrIds, 'url_key', $urlKey, $locale);
                $this->setAttribute($pid, $attrIds, 'short_description', $short, $locale);
                $this->setAttribute($pid, $attrIds, 'description', $desc, $locale);
                $this->setAttribute($pid, $attrIds, 'meta_title', $name.' — Jemla COD Demo', $locale);
                $this->setAttribute($pid, $attrIds, 'meta_description', $short, $locale);
            }

            $this->setAttribute($pid, $attrIds, 'price', $listPrice);
            $this->setAttribute($pid, $attrIds, 'special_price', $specialPrice ?? 0.0);
            $this->setAttribute($pid, $attrIds, 'special_price_from', $specialPrice ? now()->subDay()->format('Y-m-d H:i:s') : '', null, 'default');
            $this->setAttribute($pid, $attrIds, 'special_price_to', $specialPrice ? now()->addDays(30)->format('Y-m-d H:i:s') : '', null, 'default');
            $this->setAttribute($pid, $attrIds, 'status', true, null, 'default');
            $this->setAttribute($pid, $attrIds, 'visible_individually', true);
            $this->setAttribute($pid, $attrIds, 'guest_checkout', true);
            $this->setAttribute($pid, $attrIds, 'manage_stock', true, null, 'default');
            $this->setAttribute($pid, $attrIds, 'new', $index < 15);
            $this->setAttribute($pid, $attrIds, 'featured', $index < 10);
            $this->setAttribute($pid, $attrIds, 'weight', '1');

            DB::table('product_inventories')->updateOrInsert(
                ['product_id' => $pid, 'inventory_source_id' => 1],
                ['qty' => $qty]
            );
            DB::table('product_channels')->updateOrInsert(
                ['product_id' => $pid, 'channel_id' => 1]
            );

            // Categories: main + NOS PROMOS when on sale.
            DB::table('product_categories')->where('product_id', $pid)->delete();
            $cats = array_filter([$categoryIds[$catSlug] ?? null]);
            if ($specialPrice && isset($categoryIds['nos-promos'])) {
                $cats[] = $categoryIds['nos-promos'];
            }
            foreach (array_unique($cats) as $catId) {
                DB::table('product_categories')->insert([
                    'product_id' => $pid, 'category_id' => $catId,
                ]);
            }

            // Image (real Jemla catalogue photo, uploaded once to storage).
            DB::table('product_images')->where('product_id', $pid)->delete();
            DB::table('product_images')->insert([
                'type' => 'images',
                'path' => 'demo-products/'.$suffix.'.jpg',
                'product_id' => $pid,
                'position' => 1,
            ]);

            // Promotion toggles: gift-eligible cheap items, buy-2, daily deals.
            DB::table('product_promotion_settings')->updateOrInsert(
                ['product_id' => $pid],
                [
                    'eligible_as_gift' => $special <= 50 ? 1 : 0,
                    'eligible_buy2_half' => $special <= 150 ? 1 : 0,
                    'in_daily_deal' => $index < 8 ? 1 : 0,
                    'offers_enabled' => 1,
                    'show_low_stock_badge' => 1,
                    'show_fbt' => 1,
                    'allow_reviews' => 1,
                    'updated_at' => now(),
                ]
            );

            $flat->refresh($product->refresh());
            $index++;
        }
    }

    protected function themeSection(string $type, string $name, int $sort, array $optionsByLocale): void
    {
        $id = DB::table('theme_customizations')
            ->where('type', $type)->where('name', $name)->value('id');

        if (! $id) {
            $id = DB::table('theme_customizations')->insertGetId([
                'theme_code' => 'default', 'type' => $type, 'name' => $name,
                'sort_order' => $sort, 'status' => 1, 'channel_id' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        } else {
            DB::table('theme_customizations')->where('id', $id)
                ->update(['sort_order' => $sort, 'status' => 1, 'updated_at' => now()]);
        }

        foreach ($optionsByLocale as $locale => $options) {
            DB::table('theme_customization_translations')->updateOrInsert(
                ['theme_customization_id' => $id, 'locale' => $locale],
                ['options' => json_encode($options, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]
            );
        }
    }

    protected function seedTheme(array $categoryIds): void
    {
        // Disable stock demo sections (keep footer_links + services_content).
        DB::table('theme_customizations')
            ->whereIn('type', ['image_carousel', 'static_content'])
            ->where('name', 'not like', 'Demo %')
            ->update(['status' => 0]);

        $img = fn (string $sku) => '/cache/medium/demo-products/'.$sku.'.jpg';

        $heroAr = '<div style="background:linear-gradient(135deg,#0f172a,#7f1d1d);color:#fff;border-radius:24px;padding:36px 24px;margin:16px auto;max-width:1200px;text-align:center">'
            .'<p style="display:inline-block;background:#dc2626;padding:4px 14px;border-radius:999px;font-weight:700">🇲🇦 متجر تجريبي — Jemla COD</p>'
            .'<h2 style="font-size:clamp(28px,5vw,48px);font-weight:900;margin:14px 0">خلّص مرة وحدة، والمنصة تولي ديالك 🚀</h2>'
            .'<p style="font-size:18px;opacity:.92;max-width:720px;margin:0 auto">هادا متجر COD خدام بالصح: منتجات، عروض، دفع عند الاستلام، فريق تأكيد، سوق، وتتبع الطلبات. تصفح كزبون… ومن بعد دخل للوحة وشوف المنصة من الداخل.</p>'
            .'<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:20px">'
            .'<a href="/nos-promos" style="background:#dc2626;color:#fff;padding:14px 28px;border-radius:14px;font-weight:800;text-decoration:none">🛍️ شوف العروض</a>'
            .'<a href="/admin" style="background:#fff;color:#0f172a;padding:14px 28px;border-radius:14px;font-weight:800;text-decoration:none">🎮 دخل للوحة التأكيد</a></div>'
            .'<div style="display:flex;gap:10px;justify-content:center;margin-top:24px;flex-wrap:wrap">'
            .'<img src="'.$img('W8-ULTRA-MAX').'" style="width:110px;height:110px;object-fit:cover;border-radius:16px">'
            .'<img src="'.$img('MINI-PROJECTEUR-HD').'" style="width:110px;height:110px;object-fit:cover;border-radius:16px">'
            .'<img src="'.$img('FRITEUSE-AIR-5L').'" style="width:110px;height:110px;object-fit:cover;border-radius:16px">'
            .'<img src="'.$img('MANETTE-PRO').'" style="width:110px;height:110px;object-fit:cover;border-radius:16px">'
            .'</div><p style="margin-top:16px;opacity:.85">💵 الدفع عند الاستلام &nbsp;•&nbsp; 🚚 توصيل لجميع المدن &nbsp;•&nbsp; 📞 تأكيد بالتيليفون قبل الشحن</p></div>';

        $heroFr = '<div style="background:linear-gradient(135deg,#0f172a,#7f1d1d);color:#fff;border-radius:24px;padding:36px 24px;margin:16px auto;max-width:1200px;text-align:center">'
            .'<p style="display:inline-block;background:#dc2626;padding:4px 14px;border-radius:999px;font-weight:700">🇲🇦 Boutique démo — Jemla COD</p>'
            .'<h2 style="font-size:clamp(28px,5vw,48px);font-weight:900;margin:14px 0">Payez une fois, la plateforme est à vous 🚀</h2>'
            .'<p style="font-size:18px;opacity:.92;max-width:720px;margin:0 auto">Une vraie boutique COD : produits, promos, paiement à la livraison, équipe de confirmation, souk et suivi des commandes. Parcourez comme un client… puis entrez dans le panneau.</p>'
            .'<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:20px">'
            .'<a href="/nos-promos" style="background:#dc2626;color:#fff;padding:14px 28px;border-radius:14px;font-weight:800;text-decoration:none">🛍️ Voir les promos</a>'
            .'<a href="/admin" style="background:#fff;color:#0f172a;padding:14px 28px;border-radius:14px;font-weight:800;text-decoration:none">🎮 Panneau de confirmation</a></div></div>';

        $this->themeSection('static_content', 'Demo Hero', 1, [
            'ar' => ['html' => $heroAr, 'css' => ''],
            'fr' => ['html' => $heroFr, 'css' => ''],
            'en' => ['html' => $heroFr, 'css' => ''],
        ]);

        $tiles = '';
        foreach ($this->categories as $slug => [$nameAr, $nameFr, $imageSku]) {
            $tiles .= '<a href="/'.$slug.'" style="flex:1 1 160px;text-decoration:none;color:#0f172a;background:#fff;border:1px solid #e5e7eb;border-radius:18px;overflow:hidden;text-align:center">'
                .'<img src="'.$img($imageSku).'" style="width:100%;height:130px;object-fit:cover">'
                .'<span style="display:block;padding:12px;font-weight:800">'.$nameAr.'</span></a>';
        }
        $tilesAr = '<div style="max-width:1200px;margin:8px auto;padding:0 16px"><h2 style="font-size:26px;font-weight:900;margin:18px 0 12px">اكتشف حسب الحاجة 🔍</h2>'
            .'<div style="display:flex;gap:14px;flex-wrap:wrap">'.$tiles.'</div></div>';

        $tilesFr = str_replace(
            ['اكتشف حسب الحاجة 🔍', 'الألعاب', 'المنزل', 'الوسائط المتعددة', 'عروضنا'],
            ['Découvrir par besoin 🔍', 'GAMING', 'MAISON', 'MULTIMÉDIA', 'NOS PROMOS'],
            $tilesAr
        );

        $this->themeSection('static_content', 'Demo Categories', 3, [
            'ar' => ['html' => $tilesAr, 'css' => ''],
            'fr' => ['html' => $tilesFr, 'css' => ''],
            'en' => ['html' => $tilesFr, 'css' => ''],
        ]);

        $offersAr = '<div style="max-width:1200px;margin:8px auto;padding:0 16px"><div style="display:flex;gap:14px;flex-wrap:wrap">'
            .'<div style="flex:1 1 220px;background:#fef2f2;border:2px dashed #dc2626;border-radius:18px;padding:20px;text-align:center"><div style="font-size:34px">🚚</div><strong>توصيل مجاني</strong><p>ابتداءً من 300 درهم</p></div>'
            .'<div style="flex:1 1 220px;background:#fffbeb;border:2px dashed #f59e0b;border-radius:18px;padding:20px;text-align:center"><div style="font-size:34px">🎁</div><strong>هدية مجانية</strong><p>مع الطلبات ابتداءً من 500 درهم</p></div>'
            .'<div style="flex:1 1 220px;background:#ecfdf5;border:2px dashed #059669;border-radius:18px;padding:20px;text-align:center"><div style="font-size:34px">🛒</div><strong>اشري 2 والثالث −19%</strong><p>على المنتجات المؤهلة</p></div>'
            .'</div></div>';
        $offersFr = '<div style="max-width:1200px;margin:8px auto;padding:0 16px"><div style="display:flex;gap:14px;flex-wrap:wrap">'
            .'<div style="flex:1 1 220px;background:#fef2f2;border:2px dashed #dc2626;border-radius:18px;padding:20px;text-align:center"><div style="font-size:34px">🚚</div><strong>Livraison gratuite</strong><p>dès 300 DH</p></div>'
            .'<div style="flex:1 1 220px;background:#fffbeb;border:2px dashed #f59e0b;border-radius:18px;padding:20px;text-align:center"><div style="font-size:34px">🎁</div><strong>Cadeau offert</strong><p>dès 500 DH</p></div>'
            .'<div style="flex:1 1 220px;background:#ecfdf5;border:2px dashed #059669;border-radius:18px;padding:20px;text-align:center"><div style="font-size:34px">🛒</div><strong>2 achetés, le 3e −19%</strong><p>sur les produits éligibles</p></div>'
            .'</div></div>';

        $this->themeSection('static_content', 'Demo Offers', 5, [
            'ar' => ['html' => $offersAr, 'css' => ''],
            'fr' => ['html' => $offersFr, 'css' => ''],
            'en' => ['html' => $offersFr, 'css' => ''],
        ]);

        $platformAr = '<div style="background:#0f172a;color:#fff;border-radius:24px;padding:32px 24px;margin:24px auto;max-width:1200px">'
            .'<h2 style="font-size:28px;font-weight:900;text-align:center">شنو كاين وراء المتجر؟ 👀</h2>'
            .'<p style="text-align:center;opacity:.9">دخل بالحساب التجريبي وجرب المنصة كاملة — البيانات كتتعاود كل ليلة</p>'
            .'<div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:20px">'
            .'<a href="/admin/cod/orders" style="flex:1 1 200px;background:#1e293b;color:#fff;border-radius:16px;padding:18px;text-decoration:none"><strong>📞 لوحة التأكيد</strong><p style="opacity:.85">توزيع الطلبات على الفريق بالنسب، مكالمات وحالات حقيقية</p></a>'
            .'<a href="/admin/cod/analytics" style="flex:1 1 200px;background:#1e293b;color:#fff;border-radius:16px;padding:18px;text-decoration:none"><strong>📊 التحليلات</strong><p style="opacity:.85">نسبة التأكيد والتوصيل والروتور لكل مؤكد</p></a>'
            .'<a href="/admin/cod/souk" style="flex:1 1 200px;background:#1e293b;color:#fff;border-radius:16px;padding:18px;text-decoration:none"><strong>🛒 السوق</strong><p style="opacity:.85">مصدر المنتجات من السوق ملي يسالي الستوك</p></a>'
            .'<a href="/admin/simo/companies" style="flex:1 1 200px;background:#1e293b;color:#fff;border-radius:16px;padding:18px;text-decoration:none"><strong>🚚 شركات التوصيل</strong><p style="opacity:.85">الطرود والتتبع وتسوية الفلوس</p></a>'
            .'</div><p style="text-align:center;margin-top:18px">الدخول: <strong>demo@demo.casajemla.com</strong> / <strong>demo1234</strong></p></div>';

        $this->themeSection('static_content', 'Demo Platform', 10, [
            'ar' => ['html' => $platformAr, 'css' => ''],
            'fr' => ['html' => $platformAr, 'css' => ''],
            'en' => ['html' => $platformAr, 'css' => ''],
        ]);

        // Product sections (carousel/grid with real category filters).
        $sections = [
            ['Demo Offers Carousel', 'product_carousel', 4, '🔥 عروضنا', '🔥 Nos Promos', $categoryIds['nos-promos'] ?? null],
            ['Demo New Arrivals', 'product_carousel', 6, '✨ وصل حديثاً', '✨ Nouveautés', null],
            ['Demo Gaming Grid', 'product_grid', 7, '🎮 الألعاب', '🎮 GAMING', $categoryIds['gaming'] ?? null],
            ['Demo Maison Grid', 'product_grid', 8, '🏠 المنزل', '🏠 MAISON', $categoryIds['maison'] ?? null],
            ['Demo Multimedia Carousel', 'product_carousel', 9, '📺 الوسائط المتعددة', '📺 MULTIMÉDIA', $categoryIds['multimedia'] ?? null],
        ];
        foreach ($sections as [$name, $type, $sort, $titleAr, $titleFr, $catId]) {
            $filters = ['sort' => 'created_at-desc', 'limit' => 8];
            if ($catId) {
                $filters['category_id'] = $catId;
            }
            $this->themeSection($type, $name, $sort, [
                'ar' => ['title' => $titleAr, 'filters' => $filters],
                'fr' => ['title' => $titleFr, 'filters' => $filters],
                'en' => ['title' => $titleFr, 'filters' => $filters],
            ]);
        }

        // Retire the old Jemla * carousels in favour of the Demo * ones.
        DB::table('theme_customizations')
            ->where('name', 'like', 'Jemla %')
            ->update(['status' => 0]);

        DB::table('theme_customizations')
            ->whereIn('type', ['footer_links', 'services_content'])
            ->update(['sort_order' => DB::raw("CASE WHEN type = 'footer_links' THEN 11 ELSE 12 END"), 'status' => 1]);
    }

    protected function seedChannel(): void
    {
        foreach ([
            'ar' => ['Jemla COD — متجر تجريبي', 'منصة الدفع عند الاستلام للبائعين المغاربة — متجر تجريبي'],
            'fr' => ['Jemla COD — Boutique démo', 'Plateforme COD pour vendeurs marocains — boutique de démonstration'],
        ] as $locale => [$name, $desc]) {
            DB::table('channel_translations')->updateOrInsert(
                ['channel_id' => 1, 'locale' => $locale],
                [
                    'name' => $name, 'description' => $desc,
                    'home_seo' => json_encode([
                        'meta_title' => $name,
                        'meta_description' => $desc,
                        'meta_keywords' => 'COD, Maroc, paiement à la livraison, Jemla',
                    ], JSON_UNESCAPED_UNICODE),
                ]
            );
        }
    }

    protected function seedOrders(array $users): void
    {
        $oldIds = CodOrder::where('external_id', 'like', 'DEMO-%')->pluck('id');
        SoukTask::whereIn('cod_order_id', $oldIds)->delete();
        CodOrder::whereIn('id', $oldIds)->delete();

        $items = collect($this->products)->map(fn ($p, $suffix) => [
            'sku' => 'JEMLA-'.$suffix, 'name' => $p[0], 'price' => (float) $p[2],
        ])->values();

        $names = ['Yasmine Démo', 'Omar Test', 'Salma Démo', 'Karim Test', 'Nadia Démo',
            'Mehdi Test', 'Lina Démo', 'Sofiane Test', 'Imane Démo', 'Reda Test',
            'Hiba Démo', 'Anas Test', 'Meryem Démo', 'Yassine Test', 'Sara Démo'];
        $cities = ['Casablanca', 'Rabat', 'Agadir', 'Marrakech', 'Tanger', 'Fès', 'Meknès',
            'Oujda', 'Kénitra', 'Tétouan', 'Mohammedia', 'El Jadida', 'Béni Mellal', 'Laâyoune', 'Safi'];

        $plan = [
            ['pending_confirmation', 'sara', 0, null],
            ['pending_confirmation', 'sara', 0, 'no_answer'],
            ['pending_confirmation', 'youssef', 0, 'postponed'],
            ['pending_confirmation', 'demo', 0, null],
            ['pending_confirmation', 'hamza', 0, null],
            ['whatsapp_unconfirmed', 'sara', 2, null],
            ['confirmed', 'sara', 1, 'confirmed'],
            ['confirmed', 'youssef', 1, 'confirmed'],
            ['confirmed', 'demo', 1, 'confirmed'],
            ['canceled', 'hamza', 1, 'refused'],
            ['canceled', 'sara', 2, null],
            ['sent_to_delivery', 'youssef', 2, 'confirmed'],
            ['sent_to_delivery', 'demo', 2, 'confirmed'],
            ['delivered', 'sara', 3, 'confirmed'],
            ['returned', 'youssef', 3, 'confirmed'],
        ];

        foreach ($plan as $i => [$status, $assignee, $daysAgo, $callResult]) {
            $n = $i + 1;
            $item = $i === 4
                ? ['sku' => 'JEMLA-W8-ULTRA-MAX', 'name' => $this->products['W8-ULTRA-MAX'][0], 'price' => 230.0]
                : $items[$i % $items->count()];
            $qty = ($i % 3) + 1;
            $total = round($item['price'] * $qty + ($item['price'] * $qty >= 300 ? 0 : 29), 2);
            $created = now()->subDays($daysAgo)->subHours($i);
            $phone = '06000000'.str_pad((string) $n, 2, '0', STR_PAD_LEFT);

            $order = CodOrder::create([
                'external_id' => 'DEMO-'.str_pad((string) $n, 3, '0', STR_PAD_LEFT),
                'status' => $status,
                'store_status' => $status,
                'assigned_to' => $users[$assignee]->id,
                'assigned_at' => $created,
                'confirmation_attempts' => $callResult ? 1 : 0,
                'callback_at' => $callResult === 'postponed' ? now()->addDay() : null,
                'confirmation_sent_at' => $status === 'whatsapp_unconfirmed' ? $created : null,
                'whatsapp_unconfirmed_at' => $status === 'whatsapp_unconfirmed' ? now()->subDay() : null,
                'customer_name' => $names[$i],
                'customer_phone' => $phone,
                'customer_phone_normalized' => '+212'.substr($phone, 1),
                'city' => $cities[$i],
                'address' => 'عنوان تجريبي رقم '.$n,
                'grand_total' => $total,
                'currency_code' => 'MAD',
                'items_count' => $qty,
                'source' => 'import',
                'payload' => ['items' => [[
                    'sku' => $item['sku'], 'name' => $item['name'],
                    'qty' => $qty, 'price' => $item['price'],
                ]]],
            ]);
            $order->forceFill(['created_at' => $created, 'updated_at' => $created])->save();

            if ($callResult) {
                CodCallLog::create([
                    'cod_order_id' => $order->id,
                    'confirmer_id' => $users[$assignee]->id,
                    'result' => $callResult,
                    'note' => 'مكالمة تجريبية',
                    'callback_at' => $callResult === 'postponed' ? now()->addDay() : null,
                    'called_at' => $created->copy()->addHour(),
                ]);
            }
        }
    }

    protected function seedSouk(array $users): void
    {
        SoukTask::where('note', 'like', 'DEMO%')->delete();
        $skus = ['Z78', 'WS91', 'CASQUE-GAMER', 'LAMPE-SOLAIRE'];
        $stages = [
            ['assigned', []],
            ['claimed', ['buyer_id' => $users['buyer']->id ?? null, 'claimed_at' => now()->subHours(5)]],
            ['purchased', ['buyer_id' => $users['buyer']->id ?? null, 'claimed_at' => now()->subDay(), 'purchased_at' => now()->subHours(8), 'purchase_price' => 80]],
            ['verified', ['buyer_id' => $users['buyer']->id ?? null, 'controller_id' => $users['controller']->id ?? null, 'claimed_at' => now()->subDays(2), 'purchased_at' => now()->subDay(), 'received_at' => now()->subHours(6), 'verified_at' => now()->subHours(5), 'purchase_price' => 95]],
        ];
        foreach ($skus as $i => $suffix) {
            $product = Product::where('sku', 'JEMLA-'.$suffix)->first();
            if (! $product) {
                continue;
            }
            [$stage, $extra] = $stages[$i];
            SoukTask::create(array_merge([
                'product_id' => $product->id,
                'qty' => 2,
                'status' => $stage,
                'sale_price' => (float) $this->products[$suffix][2],
                'deadline_at' => now()->addDay(),
                'note' => 'DEMO souk task',
            ], $extra));
        }
    }


    /** Real Bagisto store orders (sales/invoices/shipments showcase). */
    protected function seedStoreOrders(): array
    {
        $oldIds = DB::table('orders')->where('increment_id', 'like', 'DEMO-%')->pluck('id');
        foreach (['order_transactions', 'refunds', 'shipments', 'invoices', 'delivery_parcels', 'order_payment', 'order_items'] as $table) {
            if (\Schema::hasTable($table)) {
                DB::table($table)->whereIn('order_id', $oldIds)->delete();
            }
        }
        DB::table('orders')->whereIn('id', $oldIds)->delete();

        $plan = [
            ['pending', 'W8-ULTRA-MAX', 1, 'Yasmine', 'Démo'],
            ['processing', 'FRITEUSE-AIR-5L', 1, 'Omar', 'Test'],
            ['processing', 'EB-20', 2, 'Salma', 'Démo'],
            ['completed', 'MINI-PROJECTEUR-HD', 1, 'Karim', 'Test'],
            ['completed', 'TONDEUSE-HTC-AT129', 1, 'Nadia', 'Démo'],
            ['canceled', 'MANETTE-PRO', 1, 'Mehdi', 'Test'],
        ];
        $ids = [];
        foreach ($plan as $i => [$status, $suffix, $qty, $first, $last]) {
            $price = (float) $this->products[$suffix][2];
            $subTotal = $price * $qty;
            $shipping = $subTotal >= 300 ? 0 : 29;
            $grand = $subTotal + $shipping;
            $created = now()->subDays($i)->subHours(3);
            $orderId = DB::table('orders')->insertGetId([
                'increment_id' => 'DEMO-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'status' => $status, 'channel_name' => 'Jemla COD Demo',
                'is_guest' => 1, 'customer_email' => 'client'.($i + 1).'@demo.casajemla.com',
                'customer_first_name' => $first, 'customer_last_name' => $last,
                'shipping_method' => 'flatrate_flatrate', 'shipping_title' => 'Livraison COD',
                'total_item_count' => 1, 'total_qty_ordered' => $qty,
                'base_currency_code' => 'MAD', 'channel_currency_code' => 'MAD', 'order_currency_code' => 'MAD',
                'grand_total' => $grand, 'base_grand_total' => $grand,
                'sub_total' => $subTotal, 'base_sub_total' => $subTotal,
                'shipping_amount' => $shipping, 'base_shipping_amount' => $shipping,
                'sub_total_incl_tax' => $subTotal, 'base_sub_total_incl_tax' => $subTotal,
                'shipping_amount_incl_tax' => $shipping, 'base_shipping_amount_incl_tax' => $shipping,
                'channel_id' => 1, 'created_at' => $created, 'updated_at' => $created,
            ]);
            $ids[] = $orderId;
            $product = Product::where('sku', 'JEMLA-'.$suffix)->first();
            DB::table('order_items')->insert([
                'sku' => 'JEMLA-'.$suffix, 'type' => 'simple',
                'name' => $this->products[$suffix][0], 'weight' => 1, 'total_weight' => $qty,
                'qty_ordered' => $qty, 'qty_shipped' => $status === 'completed' ? $qty : 0,
                'qty_invoiced' => $status === 'completed' ? $qty : 0,
                'qty_canceled' => $status === 'canceled' ? $qty : 0,
                'price' => $price, 'base_price' => $price,
                'total' => $subTotal, 'base_total' => $subTotal,
                'price_incl_tax' => $price, 'base_price_incl_tax' => $price,
                'total_incl_tax' => $subTotal, 'base_total_incl_tax' => $subTotal,
                'product_id' => $product?->id, 'product_type' => 'simple',
                'order_id' => $orderId, 'created_at' => $created, 'updated_at' => $created,
            ]);
            DB::table('order_payment')->insert([
                'order_id' => $orderId, 'method' => 'cashondelivery',
                'method_title' => 'الدفع عند الاستلام',
                'created_at' => $created, 'updated_at' => $created,
            ]);

            if ($status === 'completed') {
                $invoiceId = DB::table('invoices')->insertGetId([
                    'increment_id' => 'DEMO-INV-'.($i + 1), 'state' => 'paid', 'total_qty' => $qty,
                    'base_currency_code' => 'MAD', 'channel_currency_code' => 'MAD', 'order_currency_code' => 'MAD',
                    'sub_total' => $subTotal, 'base_sub_total' => $subTotal,
                    'grand_total' => $grand, 'base_grand_total' => $grand,
                    'shipping_amount' => $shipping, 'base_shipping_amount' => $shipping,
                    'sub_total_incl_tax' => $subTotal, 'base_sub_total_incl_tax' => $subTotal,
                    'shipping_amount_incl_tax' => $shipping, 'base_shipping_amount_incl_tax' => $shipping,
                    'order_id' => $orderId, 'created_at' => $created, 'updated_at' => $created,
                ]);
                DB::table('shipments')->insert([
                    'status' => 'delivered', 'total_qty' => $qty, 'total_weight' => $qty,
                    'carrier_code' => 'sendit', 'carrier_title' => 'Sendit (Demo)',
                    'track_number' => 'DEMO-TRK-'.($i + 1), 'order_id' => $orderId,
                    'inventory_source_id' => 1, 'inventory_source_name' => 'Default',
                    'created_at' => $created, 'updated_at' => $created,
                ]);
                DB::table('order_transactions')->insert([
                    'transaction_id' => 'DEMO-TXN-'.($i + 1), 'status' => 'paid', 'type' => 'cashondelivery',
                    'amount' => $grand, 'payment_method' => 'cashondelivery',
                    'invoice_id' => $invoiceId, 'order_id' => $orderId,
                    'created_at' => $created, 'updated_at' => $created,
                ]);
            }
        }

        return $ids;
    }

    /** Conversations, parcels, sellers/payouts/POS/loyalty/cash, promo rules. */
    protected function seedShowcaseExtras(array $users, array $storeOrderIds = []): void
    {
        // WhatsApp conversations inbox (fake, AI off, nothing can send).
        if (\Schema::hasTable('cod_conversations')) {
            DB::table('cod_whatsapp_messages')->where('phone', 'like', '06000000%')->delete();
            DB::table('cod_conversations')->where('phone', 'like', '06000000%')->delete();
            $chats = [
                ['0600000021', 'W8-ULTRA-MAX', 'collecting', 'السلام، بغيت نطلب الساعة الذكية W8', 'مرحباً بيك 👋 الثمن 230 درهم والدفع عند الاستلام. شنو الاسم والمدينة؟'],
                ['0600000022', 'FRITEUSE-AIR-5L', 'awaiting_confirmation', 'واش المقلاة الهوائية باقية متوفرة؟', 'آه متوفرة ✅ 599 درهم، توصيل مجاني. نأكدو الطلب؟'],
                ['0600000023', 'EB-20', 'escalated', 'عندي مشكل فالطلب ديالي', 'سمح لينا، غادي يتواصل معاك واحد من الفريق دابا.'],
            ];
            foreach ($chats as $i => [$phone, $sku, $state, $in, $out]) {
                $convId = DB::table('cod_conversations')->insertGetId([
                    'phone' => $phone, 'product_sku' => 'JEMLA-'.$sku,
                    'state' => $state, 'collected' => json_encode(['demo' => true]),
                    'ai_enabled' => 0, 'last_message_at' => now()->subHours($i + 1),
                    'created_at' => now()->subHours($i + 2), 'updated_at' => now()->subHours($i + 1),
                ]);
                foreach ([['in', $in], ['out', $out]] as $j => [$dir, $body]) {
                    DB::table('cod_whatsapp_messages')->insert([
                        'direction' => $dir, 'provider' => 'demo', 'phone' => $phone,
                        'body' => $body, 'status' => 'demo', 'sender' => $dir === 'in' ? 'customer' : 'demo',
                        'created_at' => now()->subHours($i + 1)->addMinutes($j * 5),
                        'updated_at' => now()->subHours($i + 1)->addMinutes($j * 5),
                    ]);
                }
            }
        }

        // Delivery parcels (demo providers, no real API configured).
        if (\Schema::hasTable('delivery_parcels')) {
            DB::table('delivery_parcels')->where('parcel_code', 'like', 'DEMO-%')->delete();
            $parcels = [
                ['sendit', 'DEMO-SND-001', 'in_transit'],
                ['ozon', 'DEMO-OZN-002', 'delivered'],
                ['cathedis', 'DEMO-CAT-003', 'returned'],
                ['amana', 'DEMO-AMN-004', 'pending'],
            ];
            foreach ($parcels as $i => [$provider, $code, $status]) {
                DB::table('delivery_parcels')->insert([
                    'order_id' => $storeOrderIds[$i % max(1, count($storeOrderIds))] ?? null,
                    'provider' => $provider, 'parcel_code' => $code,
                    'status' => $status, 'last_status' => $status,
                    'sent_at' => now()->subDays($i), 'created_at' => now()->subDays($i),
                    'updated_at' => now()->subHours($i),
                ]);
            }
        }

        // Marketplace showcase: sellers, payouts, POS, loyalty, cash.
        foreach (['payouts', 'pos_sales', 'pos_registers', 'loyalty_points', 'cash_handovers', 'sellers'] as $table) {
            if (\Schema::hasTable($table)) {
                DB::table($table)->delete();
            }
        }
        $sellerIds = [];
        foreach ([
            ['Yassine Démo', 'Boutique Yassine (Demo)', 10, 'approved', 1],
            ['Salma Test', 'Salma Store (Demo)', 12, 'approved', 0],
            ['Omar Démo', 'Omar Gadgets (Demo)', 15, 'pending', 0],
        ] as [$name, $shop, $commission, $status, $trusted]) {
            $sellerIds[] = DB::table('sellers')->insertGetId([
                'name' => $name, 'shop_name' => $shop, 'slug' => Str::slug($shop),
                'phone' => '060000003'.count($sellerIds), 'email' => 'seller'.count($sellerIds).'@demo.casajemla.com',
                'commission_rate' => $commission, 'status' => $status, 'trusted' => $trusted,
                'created_at' => now()->subDays(10), 'updated_at' => now(),
            ]);
        }
        foreach ([
            [$sellerIds[0], 2450, 'cash', 'paid'],
            [$sellerIds[0], 1180, 'bank', 'approved'],
            [$sellerIds[1], 760, 'cash', 'pending'],
        ] as [$sellerId, $amount, $method, $status]) {
            DB::table('payouts')->insert([
                'seller_id' => $sellerId, 'amount' => $amount, 'method' => $method,
                'status' => $status, 'note' => 'DEMO payout',
                'paid_at' => $status === 'paid' ? now()->subDay() : null,
                'created_at' => now()->subDays(2), 'updated_at' => now(),
            ]);
        }
        $registerId = DB::table('pos_registers')->insertGetId([
            'name' => 'Caisse Démo', 'cashier_id' => $users['demo']->id,
            'status' => 'open', 'opened_at' => now()->subHours(4),
            'created_at' => now()->subHours(4), 'updated_at' => now(),
        ]);
        foreach (['EB-20', 'CABLE-USB-C-2M', 'TONDEUSE-HTC-AT129'] as $suffix) {
            $product = Product::where('sku', 'JEMLA-'.$suffix)->first();
            DB::table('pos_sales')->insert([
                'register_id' => $registerId, 'product_id' => $product?->id,
                'product_name' => $this->products[$suffix][0], 'sku' => 'JEMLA-'.$suffix,
                'qty' => 1, 'price' => $this->products[$suffix][2], 'discount' => 0,
                'total' => $this->products[$suffix][2], 'payment_method' => 'cash',
                'cashier_id' => $users['demo']->id, 'sold_at' => now()->subHours(2),
                'created_at' => now()->subHours(2), 'updated_at' => now(),
            ]);
        }
        DB::table('cash_handovers')->insert([
            'admin_id' => $users['sara']->id, 'amount' => 3240, 'status' => 'pending',
            'note' => 'DEMO — فلوس التوصيل ديال اليوم',
            'created_at' => now()->subHours(3), 'updated_at' => now(),
        ]);

        // Promotion rules visitors can view (cart + catalog).
        DB::table('cart_rules')->where('name', 'like', 'DEMO%')->delete();
        DB::table('cart_rules')->insert([
            'name' => 'DEMO — خصم 10% فوق 400 درهم', 'description' => 'قاعدة تجريبية',
            'status' => 1, 'coupon_type' => 1, 'condition_type' => 2,
            'action_type' => 'by_percent', 'discount_amount' => 10,
            'sort_order' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('catalog_rules')->where('name', 'like', 'DEMO%')->delete();
        DB::table('catalog_rules')->insert([
            'name' => 'DEMO — تخفيضات الموسم', 'description' => 'قاعدة تجريبية',
            'status' => 1, 'condition_type' => 2,
            'action_type' => 'by_percent', 'discount_amount' => 15,
            'sort_order' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
