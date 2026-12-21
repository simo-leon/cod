<?php

namespace Simo\JemlaSeo\Services;

/**
 * Jemla En Ligne SEO content for "jemla / جملة" keyword demand
 * (ar/fr/en), prepared 2026-12-18.
 *
 * Honesty rules (Simo): the store is retail cash-on-delivery today;
 * a wholesale (بيع بالجملة) panel is planned later. Wholesale-intent
 * keywords therefore land on a clearly labelled "coming soon" page —
 * no wholesale prices, minimums or terms are invented. Promo DH
 * thresholds stay hidden. Arabic is master, FR/EN follow.
 */
class SeoContent
{
    public const LOCALES = ['ar', 'fr', 'en'];

    /** Homepage meta per locale (channel_translations.home_seo). */
    public static function homeSeo(): array
    {
        return [
            'ar' => [
                'meta_title' => 'جملة أونلاين (Jemla En Ligne) | تسوق إلكتروني في المغرب — الدفع عند الاستلام',
                'meta_description' => 'جملة أونلاين متجر إلكتروني مغربي من الدار البيضاء: إلكترونيات وأدوات ومنتجات المنزل والجمال بأسعار في متناول الجميع. توصيل لجميع أنحاء المغرب والدفع عند الاستلام.',
                'meta_keywords' => 'جملة أونلاين, jemla en ligne, jemla maroc, جملة المغرب, تسوق إلكتروني المغرب, الدفع عند الاستلام, متجر إلكتروني الدار البيضاء',
            ],
            'fr' => [
                'meta_title' => 'Jemla En Ligne | Boutique en ligne au Maroc — Paiement à la livraison',
                'meta_description' => 'Jemla En Ligne, boutique marocaine à Casablanca : électronique, outils, maison et beauté à prix accessibles. Livraison partout au Maroc et paiement à la livraison.',
                'meta_keywords' => 'jemla en ligne, jemla maroc, jemla casablanca, boutique en ligne maroc, paiement à la livraison, achat en ligne maroc',
            ],
            'en' => [
                'meta_title' => 'Jemla En Ligne | Online Shopping in Morocco — Cash on Delivery',
                'meta_description' => 'Jemla En Ligne is a Moroccan online store from Casablanca: electronics, tools, home and beauty products at accessible prices. Delivery across Morocco, cash on delivery.',
                'meta_keywords' => 'jemla en ligne, jemla morocco, jemla casablanca, online shopping morocco, cash on delivery morocco',
            ],
        ];
    }

    /**
     * Category meta templates per locale. {name} is the category's own
     * translated name, so every active category (incl. subcategories)
     * gets a unique, honest title/description.
     */
    public static function categoryMeta(string $locale, string $name): array
    {
        return match ($locale) {
            'ar' => [
                'meta_title' => $name.' | جملة أونلاين — الدفع عند الاستلام في المغرب',
                'meta_description' => 'تسوق '.$name.' في جملة أونلاين (Jemla En Ligne) بأسعار في متناول الجميع، مع التوصيل لجميع أنحاء المغرب والدفع عند الاستلام بعد التحقق من طلبك.',
                'meta_keywords' => $name.', جملة أونلاين, jemla en ligne, شراء '.$name.' في المغرب, الدفع عند الاستلام',
            ],
            'fr' => [
                'meta_title' => $name.' | Jemla En Ligne — Paiement à la livraison au Maroc',
                'meta_description' => 'Achetez '.$name.' sur Jemla En Ligne à prix accessibles, avec livraison partout au Maroc et paiement à la livraison.',
                'meta_keywords' => $name.', jemla en ligne, jemla maroc, acheter '.$name.' au maroc, paiement à la livraison',
            ],
            default => [
                'meta_title' => $name.' | Jemla En Ligne — Cash on Delivery in Morocco',
                'meta_description' => 'Shop '.$name.' at Jemla En Ligne at accessible prices, with delivery across Morocco and cash on delivery.',
                'meta_keywords' => $name.', jemla en ligne, jemla morocco, buy '.$name.' in morocco, cash on delivery',
            ],
        };
    }

    /** Short intro paragraph shown on main category pages. */
    public static function categoryIntro(string $locale, string $name): string
    {
        return match ($locale) {
            'ar' => '<p>اكتشف تشكيلة '.$name.' في <strong>جملة أونلاين</strong>: منتجات مختارة بأسعار في متناول الجميع، توصيل سريع في جميع أنحاء المغرب، والدفع عند الاستلام بعد ما تتحقق من طلبك. كنتصلو بيك قبل الإرسال باش نأكدو الطلب.</p>',
            'fr' => '<p>Découvrez la sélection '.$name.' sur <strong>Jemla En Ligne</strong> : des produits choisis à prix accessibles, livraison rapide partout au Maroc et paiement à la livraison. Nous vous appelons avant l\'expédition pour confirmer votre commande.</p>',
            default => '<p>Discover the '.$name.' selection at <strong>Jemla En Ligne</strong>: chosen products at accessible prices, fast delivery across Morocco and cash on delivery. We call you before shipping to confirm your order.</p>',
        };
    }

    /** Main category slugs that get the intro paragraph. */
    public static function mainCategorySlugs(): array
    {
        return [
            'mobiles-et-tablettes', 'maison', 'multimedia', 'audio-et-son',
            'gaming', 'auto-moto', 'outils-pratiques', 'nos-promos',
            'mode-et-accessoires', 'beaute-et-soins', 'sante', 'sport',
            'jouets', 'back-to-school', 'puericulture',
        ];
    }

    /**
     * CMS pages to upsert. {whatsapp} is replaced by the apply command
     * with a wa.me link built from the admin WhatsApp number (button
     * omitted when no number is configured — never hard-coded).
     */
    public static function pages(): array
    {
        return [
            'jemla' => [
                'ar' => [
                    'page_title' => 'شنو هي جملة أونلاين؟',
                    'meta_title' => 'جملة أونلاين (Jemla En Ligne) — متجر إلكتروني مغربي في الدار البيضاء',
                    'meta_description' => 'تعرف على جملة أونلاين: متجر إلكتروني مغربي من درب عمر، الدار البيضاء. إلكترونيات وأدوات ومنتجات المنزل بأسعار في المتناول، توصيل في المغرب والدفع عند الاستلام.',
                    'meta_keywords' => 'جملة أونلاين, jemla en ligne, jemla maroc, جملة المغرب, جملة الدار البيضاء, jemla casablanca',
                    'html_content' => '<h2>شنو هي جملة أونلاين؟</h2>'
                        .'<p><strong>جملة أونلاين (Jemla En Ligne)</strong> متجر إلكتروني مغربي كيبيع بالتقسيط للزبناء في جميع أنحاء المغرب: إلكترونيات، أدوات عملية، منتجات المنزل، الجمال والعناية، الموضة والإكسسوارات، بأسعار في متناول الجميع والدفع عند الاستلام.</p>'
                        .'<h2>فين كاينة جملة أونلاين؟</h2>'
                        .'<p>العنوان ديالنا: شارع محمد السادس، مزاليا مول، ساحة النصر، درب عمر، الدار البيضاء، المغرب. والتوصيل كيوصل لجميع المدن المغربية: 24 حتى 48 ساعة في المدن الكبرى، و2 حتى 4 أيام في باقي المناطق.</p>'
                        .'<h2>واش جملة أونلاين كتبيع بالجملة؟</h2>'
                        .'<p>حالياً كنبيعو بالتقسيط مباشرة للزبناء. قسم خاص بالبيع بالجملة للبائعين والمحلات جاي قريباً — تقدر تشوف التفاصيل وتسجل اهتمامك في صفحة <a href="/page/vente-en-gros?locale=ar">البيع بالجملة — قريباً</a>.</p>'
                        .'<h2>واش جملة أونلاين هي نفسها jemlaonline؟</h2>'
                        .'<p>لا. جملة أونلاين (jemlaenligne.com) شركة مستقلة، وما عندها حتى علاقة بمواقع أخرى بأسماء قريبة بحال jemlaonline.com أو Jemla Market أو darjemla.com.</p>'
                        .'<h2>كيفاش كنطلب وكيفاش كنخلص؟</h2>'
                        .'<p>ختار المنتج، عمر معلوماتك في صفحة الطلب، وغادي نتصلو بيك باش نأكدو الطلب قبل الإرسال. الخلاص كيكون عند الاستلام، من بعد ما تتحقق من المنتج. الإرجاع والاستبدال ممكن في ظرف 7 أيام حسب شروط صفحة المنتج.</p>'
                        .'<p>تصفح <a href="/maison?locale=ar">منتجات المنزل</a>، <a href="/outils-pratiques?locale=ar">الأدوات العملية</a>، <a href="/beaute-et-soins?locale=ar">الجمال والعناية</a> أو <a href="/nos-promos?locale=ar">تخفيضاتنا</a>. عندك سؤال؟ {whatsapp}</p>',
                ],
                'fr' => [
                    'page_title' => 'C\'est quoi Jemla En Ligne ?',
                    'meta_title' => 'Jemla En Ligne — Boutique en ligne marocaine à Casablanca',
                    'meta_description' => 'Découvrez Jemla En Ligne : boutique marocaine à Derb Omar, Casablanca. Électronique, outils et maison à prix accessibles, livraison au Maroc et paiement à la livraison.',
                    'meta_keywords' => 'jemla en ligne, jemla maroc, jemla casablanca, boutique en ligne maroc, paiement à la livraison',
                    'html_content' => '<h2>C\'est quoi Jemla En Ligne ?</h2>'
                        .'<p><strong>Jemla En Ligne</strong> est une boutique en ligne marocaine qui vend au détail aux clients partout au Maroc : électronique, outils pratiques, maison, beauté et soins, mode et accessoires, à prix accessibles et avec paiement à la livraison.</p>'
                        .'<h2>Où se trouve Jemla En Ligne ?</h2>'
                        .'<p>Notre adresse : Rue Mohammed VI, Mzalia Mall, Sahat Ennasr, Derb Omar, Casablanca, Maroc. La livraison couvre tout le Maroc : 24 à 48h dans les grandes villes, 2 à 4 jours ailleurs.</p>'
                        .'<h2>Jemla En Ligne vend-elle en gros ?</h2>'
                        .'<p>Pour le moment, nous vendons au détail directement aux clients. Un espace de vente en gros pour les vendeurs et les magasins arrive bientôt — voir la page <a href="/page/vente-en-gros?locale=fr">Vente en gros — bientôt</a> pour enregistrer votre intérêt.</p>'
                        .'<h2>Jemla En Ligne, est-ce jemlaonline ?</h2>'
                        .'<p>Non. Jemla En Ligne (jemlaenligne.com) est une entreprise indépendante, sans lien avec d\'autres sites aux noms proches comme jemlaonline.com, Jemla Market ou darjemla.com.</p>'
                        .'<h2>Comment commander et payer ?</h2>'
                        .'<p>Choisissez votre produit, remplissez le formulaire de commande, et nous vous appelons pour confirmer avant l\'expédition. Vous payez à la livraison, après avoir vérifié votre produit. Retours et échanges sous 7 jours selon les conditions de la fiche produit.</p>'
                        .'<p>Parcourez la <a href="/maison?locale=fr">maison</a>, les <a href="/outils-pratiques?locale=fr">outils pratiques</a>, la <a href="/beaute-et-soins?locale=fr">beauté et soins</a> ou <a href="/nos-promos?locale=fr">nos promos</a>. Une question ? {whatsapp}</p>',
                ],
                'en' => [
                    'page_title' => 'What is Jemla En Ligne?',
                    'meta_title' => 'Jemla En Ligne — Moroccan Online Store in Casablanca',
                    'meta_description' => 'Discover Jemla En Ligne: a Moroccan online store in Derb Omar, Casablanca. Electronics, tools and home products at accessible prices, delivery in Morocco, cash on delivery.',
                    'meta_keywords' => 'jemla en ligne, jemla morocco, jemla casablanca, online store morocco, cash on delivery',
                    'html_content' => '<h2>What is Jemla En Ligne?</h2>'
                        .'<p><strong>Jemla En Ligne</strong> is a Moroccan online store selling retail to customers across Morocco: electronics, practical tools, home products, beauty and care, fashion and accessories, at accessible prices with cash on delivery.</p>'
                        .'<h2>Where is Jemla En Ligne located?</h2>'
                        .'<p>Our address: Rue Mohammed VI, Mzalia Mall, Sahat Ennasr, Derb Omar, Casablanca, Morocco. Delivery covers all of Morocco: 24–48 hours in big cities, 2–4 days elsewhere.</p>'
                        .'<h2>Does Jemla En Ligne sell wholesale?</h2>'
                        .'<p>For now we sell retail directly to customers. A wholesale space for sellers and shops is coming soon — see the <a href="/page/vente-en-gros?locale=en">Wholesale — coming soon</a> page to register your interest.</p>'
                        .'<h2>Is Jemla En Ligne the same as jemlaonline?</h2>'
                        .'<p>No. Jemla En Ligne (jemlaenligne.com) is an independent business, unrelated to similarly named sites such as jemlaonline.com, Jemla Market or darjemla.com.</p>'
                        .'<h2>How do I order and pay?</h2>'
                        .'<p>Pick your product, fill in the order form, and we call you to confirm before shipping. You pay on delivery, after checking your product. Returns and exchanges within 7 days per the product page terms.</p>'
                        .'<p>Browse <a href="/maison?locale=en">home products</a>, <a href="/outils-pratiques?locale=en">practical tools</a>, <a href="/beaute-et-soins?locale=en">beauty and care</a> or <a href="/nos-promos?locale=en">our deals</a>. A question? {whatsapp}</p>',
                ],
            ],
            'vente-en-gros' => [
                'ar' => [
                    'page_title' => 'البيع بالجملة — قريباً',
                    'meta_title' => 'البيع بالجملة في المغرب — قريباً عند جملة أونلاين (الدار البيضاء)',
                    'meta_description' => 'قسم البيع بالجملة جاي قريباً عند جملة أونلاين في الدار البيضاء: منتجات للبائعين والمحلات في جميع أنحاء المغرب. سجل اهتمامك عبر واتساب وكن أول من يعرف ملي يفتح.',
                    'meta_keywords' => 'بيع بالجملة في المغرب, البيع بالجملة, سوق الجملة, ثمن بالجملة, بيع بالجملة في الدار البيضاء, جملة المغرب, vente en gros maroc',
                    'html_content' => '<h2>البيع بالجملة عند جملة أونلاين — قريباً</h2>'
                        .'<p>كنوجدو قسم خاص <strong>بالبيع بالجملة</strong> للبائعين وأصحاب المحلات، من مقرنا في درب عمر، الدار البيضاء، مع التوصيل لجميع أنحاء المغرب.</p>'
                        .'<h2>شنو غادي يكون فيه؟</h2>'
                        .'<p>منتجات من نفس العائلات اللي كنبيعوها دابا بالتقسيط: إلكترونيات وأجهزة، أدوات عملية، منتجات المنزل، الجمال والعناية، الموضة والإكسسوارات — بتشكيلة موجهة للبائعين والمحلات. الأثمنة والشروط غادي تعلن ملي يفتح القسم رسمياً، وما غاديش نعلنو حتى رقم قبل ما يكون مؤكد.</p>'
                        .'<h2>بغيتي تكون من الأوائل؟</h2>'
                        .'<p>إلا كنتي بائع ولا عندك محل وبغيتي تعرف ملي يفتح قسم الجملة، صيفط لينا رسالة واتساب فيها اسمك والمدينة ونوع المنتجات اللي كتهمك، وغادي نعلموك ملي يبدا. {whatsapp}</p>'
                        .'<p>في انتظار الافتتاح، تقدر تتصفح <a href="/?locale=ar">متجر جملة أونلاين</a> وتشوف <a href="/nos-promos?locale=ar">تخفيضاتنا</a> الحالية بالتقسيط، أو تعرف علينا أكثر في صفحة <a href="/page/jemla?locale=ar">شنو هي جملة أونلاين؟</a></p>',
                ],
                'fr' => [
                    'page_title' => 'Vente en gros — bientôt',
                    'meta_title' => 'Vente en gros au Maroc — bientôt chez Jemla En Ligne (Casablanca)',
                    'meta_description' => 'L\'espace vente en gros arrive bientôt chez Jemla En Ligne à Casablanca : des produits pour vendeurs et magasins partout au Maroc. Enregistrez votre intérêt sur WhatsApp.',
                    'meta_keywords' => 'vente en gros maroc, vente en gros casablanca, grossiste maroc, prix de gros, jemla en ligne, jemla maroc',
                    'html_content' => '<h2>La vente en gros chez Jemla En Ligne — bientôt</h2>'
                        .'<p>Nous préparons un espace dédié à la <strong>vente en gros</strong> pour les vendeurs et les magasins, depuis Derb Omar, Casablanca, avec livraison partout au Maroc.</p>'
                        .'<h2>Qu\'est-ce qu\'on y trouvera ?</h2>'
                        .'<p>Des produits des mêmes familles que notre boutique actuelle : électronique, outils pratiques, maison, beauté et soins, mode et accessoires — dans une sélection pensée pour les vendeurs et les magasins. Les prix et conditions seront annoncés à l\'ouverture officielle, pas avant.</p>'
                        .'<h2>Vous voulez être parmi les premiers ?</h2>'
                        .'<p>Si vous êtes vendeur ou tenez un magasin, envoyez-nous un message WhatsApp avec votre nom, votre ville et les produits qui vous intéressent, et nous vous préviendrons à l\'ouverture. {whatsapp}</p>'
                        .'<p>En attendant, parcourez la <a href="/?locale=fr">boutique Jemla En Ligne</a> et <a href="/nos-promos?locale=fr">nos promos</a> actuelles au détail, ou découvrez <a href="/page/jemla?locale=fr">qui est Jemla En Ligne</a>.</p>',
                ],
                'en' => [
                    'page_title' => 'Wholesale — coming soon',
                    'meta_title' => 'Wholesale in Morocco — coming soon at Jemla En Ligne (Casablanca)',
                    'meta_description' => 'A wholesale space is coming soon at Jemla En Ligne in Casablanca: products for sellers and shops across Morocco. Register your interest on WhatsApp and be first to know.',
                    'meta_keywords' => 'wholesale morocco, wholesale casablanca, bulk buying morocco, jemla en ligne, jemla morocco',
                    'html_content' => '<h2>Wholesale at Jemla En Ligne — coming soon</h2>'
                        .'<p>We are preparing a dedicated <strong>wholesale</strong> space for sellers and shops, from Derb Omar, Casablanca, with delivery across Morocco.</p>'
                        .'<h2>What will it include?</h2>'
                        .'<p>Products from the same families as our current store: electronics, practical tools, home products, beauty and care, fashion and accessories — in a selection made for sellers and shops. Prices and terms will be announced at the official opening, not before.</p>'
                        .'<h2>Want to be among the first?</h2>'
                        .'<p>If you are a seller or run a shop, send us a WhatsApp message with your name, city and the products you are interested in, and we will let you know when it opens. {whatsapp}</p>'
                        .'<p>Meanwhile, browse the <a href="/?locale=en">Jemla En Ligne store</a> and our current retail <a href="/nos-promos?locale=en">deals</a>, or read <a href="/page/jemla?locale=en">what Jemla En Ligne is</a>.</p>',
                ],
            ],
        ];
    }

    /** FAQ entries (question, answer) per page slug + locale, for FAQPage schema. */
    public static function faqs(): array
    {
        return [
            'jemla' => [
                'ar' => [
                    ['شنو هي جملة أونلاين؟', 'جملة أونلاين (Jemla En Ligne) متجر إلكتروني مغربي كيبيع بالتقسيط في جميع أنحاء المغرب: إلكترونيات وأدوات ومنتجات المنزل والجمال بأسعار في متناول الجميع والدفع عند الاستلام.'],
                    ['فين كاينة جملة أونلاين؟', 'شارع محمد السادس، مزاليا مول، ساحة النصر، درب عمر، الدار البيضاء، المغرب. التوصيل لجميع المدن المغربية.'],
                    ['واش جملة أونلاين كتبيع بالجملة؟', 'حالياً البيع بالتقسيط للزبناء، وقسم خاص بالبيع بالجملة للبائعين والمحلات جاي قريباً.'],
                    ['واش جملة أونلاين هي نفسها jemlaonline؟', 'لا، جملة أونلاين (jemlaenligne.com) شركة مستقلة بلا علاقة بمواقع بأسماء قريبة.'],
                ],
                'fr' => [
                    ['C\'est quoi Jemla En Ligne ?', 'Jemla En Ligne est une boutique en ligne marocaine qui vend au détail partout au Maroc : électronique, outils, maison et beauté à prix accessibles, paiement à la livraison.'],
                    ['Où se trouve Jemla En Ligne ?', 'Rue Mohammed VI, Mzalia Mall, Sahat Ennasr, Derb Omar, Casablanca, Maroc. Livraison dans tout le Maroc.'],
                    ['Jemla En Ligne vend-elle en gros ?', 'Pour le moment la vente est au détail ; un espace de vente en gros pour vendeurs et magasins arrive bientôt.'],
                    ['Jemla En Ligne, est-ce jemlaonline ?', 'Non, Jemla En Ligne (jemlaenligne.com) est une entreprise indépendante, sans lien avec les sites aux noms proches.'],
                ],
                'en' => [
                    ['What is Jemla En Ligne?', 'Jemla En Ligne is a Moroccan online store selling retail across Morocco: electronics, tools, home and beauty products at accessible prices, cash on delivery.'],
                    ['Where is Jemla En Ligne located?', 'Rue Mohammed VI, Mzalia Mall, Sahat Ennasr, Derb Omar, Casablanca, Morocco. Delivery across Morocco.'],
                    ['Does Jemla En Ligne sell wholesale?', 'For now sales are retail; a wholesale space for sellers and shops is coming soon.'],
                    ['Is Jemla En Ligne the same as jemlaonline?', 'No, Jemla En Ligne (jemlaenligne.com) is an independent business, unrelated to similarly named sites.'],
                ],
            ],
            'vente-en-gros' => [
                'ar' => [
                    ['واش جملة أونلاين كتبيع بالجملة دابا؟', 'قسم البيع بالجملة كنوجدوه وغادي يفتح قريباً. حالياً البيع بالتقسيط عبر المتجر، والمهتمين يقدرو يسجلو اهتمامهم عبر واتساب.'],
                    ['فين غادي يكون البيع بالجملة؟', 'من درب عمر، الدار البيضاء، مع التوصيل لجميع أنحاء المغرب.'],
                ],
                'fr' => [
                    ['Jemla En Ligne vend-elle déjà en gros ?', 'L\'espace vente en gros est en préparation et ouvrira bientôt. En attendant, la boutique vend au détail ; les intéressés peuvent s\'enregistrer sur WhatsApp.'],
                    ['Où sera la vente en gros ?', 'Depuis Derb Omar, Casablanca, avec livraison partout au Maroc.'],
                ],
                'en' => [
                    ['Does Jemla En Ligne already sell wholesale?', 'The wholesale space is being prepared and will open soon. Meanwhile the store sells retail; interested sellers can register on WhatsApp.'],
                    ['Where will wholesale be based?', 'From Derb Omar, Casablanca, with delivery across Morocco.'],
                ],
            ],
        ];
    }

    /**
     * Organization + WebSite JSON-LD. $phone/$email/$address come from
     * admin config at runtime; empty values are omitted.
     */
    public static function schema(string $baseUrl, ?string $phone, ?string $email, ?string $address): array
    {
        $organization = [
            '@type' => 'Organization',
            '@id' => $baseUrl.'/#organization',
            'name' => 'Jemla En Ligne',
            'alternateName' => ['جملة أونلاين', 'Jemla En Ligne Maroc'],
            'url' => $baseUrl,
            'logo' => $baseUrl.'/storage/channel/1/AJDfLRINYMZQNY2GkhDZ5fqSnhbx9HKc6LSV1UJt.png',
            'sameAs' => [
                'https://www.facebook.com/61593468675996',
                'https://www.instagram.com/jemlaenligne',
            ],
        ];

        if ($email) {
            $organization['email'] = $email;
        }

        if ($phone) {
            $organization['telephone'] = $phone;
            $organization['contactPoint'] = [
                '@type' => 'ContactPoint',
                'telephone' => $phone,
                'contactType' => 'customer service',
                'areaServed' => 'MA',
                'availableLanguage' => ['ar', 'fr', 'en'],
            ];
        }

        if ($address) {
            $organization['address'] = [
                '@type' => 'PostalAddress',
                'streetAddress' => $address,
                'addressLocality' => 'Casablanca',
                'addressCountry' => 'MA',
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $organization,
                [
                    '@type' => 'WebSite',
                    '@id' => $baseUrl.'/#website',
                    'url' => $baseUrl,
                    'name' => 'Jemla En Ligne',
                    'alternateName' => 'جملة أونلاين',
                    'publisher' => ['@id' => $baseUrl.'/#organization'],
                    'inLanguage' => ['ar', 'fr', 'en'],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => [
                            '@type' => 'EntryPoint',
                            'urlTemplate' => $baseUrl.'/search?query={search_term_string}',
                        ],
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
    }

    /**
     * Canonical + hreflang alternates for an indexable shop page
     * (home, product, category, CMS page, contact, categories list).
     *
     * URL forms match the sitemap exactly: the same path per locale
     * with ?locale=ar|fr|en (product url_keys and category slugs come
     * from the default locale and serve every locale), x-default =
     * fr, the channel default. CMS pages may have a different
     * url_key per locale; pass $cmsUrlKeys (locale => url_key) for
     * those and only the locales that exist are emitted. Tracking,
     * sort and filter query params are dropped from the canonical;
     * a category ?page=N keeps its page so paginated listings stay
     * self-canonical.
     *
     * @param  array<string, string>|null  $cmsUrlKeys
     * @return array{canonical: string, alternates: array<string, string>}
     */
    public static function alternateLinks(string $baseUrl, string $path, string $currentLocale, ?array $cmsUrlKeys = null, int $page = 1): array
    {
        $baseUrl = rtrim($baseUrl, '/');
        $suffix = $page > 1 ? '&page='.$page : '';

        $alternates = [];

        if (! empty($cmsUrlKeys)) {
            foreach (self::LOCALES as $locale) {
                if (! empty($cmsUrlKeys[$locale])) {
                    $alternates[$locale] = $baseUrl.'/page/'.$cmsUrlKeys[$locale].'?locale='.$locale;
                }
            }
        } else {
            $path = trim($path, '/');

            foreach (self::LOCALES as $locale) {
                $alternates[$locale] = $baseUrl.($path === '' ? '/' : '/'.$path).'?locale='.$locale.$suffix;
            }
        }

        $canonical = $alternates[$currentLocale]
            ?? $alternates['fr']
            ?? array_values($alternates)[0];

        if (isset($alternates['fr'])) {
            $alternates['x-default'] = $alternates['fr'];
        }

        return ['canonical' => $canonical, 'alternates' => $alternates];
    }

    public static function faqSchema(string $slug, string $locale): ?array
    {
        $faqs = self::faqs()[$slug][$locale] ?? null;

        if (! $faqs) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
            ], $faqs),
        ];
    }
}
