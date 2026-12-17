<?php

namespace Simo\JemlaChat\Services;

use App\Services\Promotions\PromotionServiceInterface;
use App\Services\StoreFeatures\StoreFeatureServiceInterface;
use Illuminate\Support\Facades\Http;

/**
 * Jemla customer chatbot logic.
 *
 * One question in, one answer out — but never a rushed one. Every
 * message first goes through a "think" phase (understand()): what is
 * the visitor's intent, what product do they actually need, and only
 * then does the bot search or answer from that understanding. A vague
 * message gets a clarifying question instead of a wrong product, and
 * a question with no product meaning never triggers a product search.
 *
 * The answer is built only from verified facts: the public
 * storefront API for products, and the fixed store facts in the
 * system prompt. Gemini only phrases the answer in Darija; it never
 * invents a price, a stock level, a delivery fee or a discount.
 *
 * The visitor message is never logged and never stored.
 */
class JemlaChatService
{
    /**
     * Words that carry no product meaning, in Darija and French.
     * Stripped before a product lookup so "شحال ثمن الـ Walkie
     * Talkie Baofeng؟" becomes the keyword "walkie talkie baofeng".
     */
    protected const STOPWORDS = [
        'شحال', 'ثمن', 'ديال', 'واش', 'كيفاش', 'كيف', 'بغيت', 'بغيتي',
        'عندكم', 'كاين', 'كاينة', 'شي', 'هذا', 'هاد', 'هادي', 'هو', 'هي',
        'شنو', 'علاش', 'فين', 'ممكن', 'نطلب', 'نطلبو', 'طلب', 'نتواصل',
        'سول', 'منتج', 'المنتج', 'منتجات', 'حاجة', 'سلام', 'مرحبا', 'اهلا', 'أهلا', 'عافاك', 'عليكم', 'طقس',
        'عفاك', 'صافي', 'واخا', 'دفع', 'عند', 'استلام', 'توصيل', 'تبديل',
        'ارجاع', 'إرجاع', 'يوم', 'اليوم', 'عرض', 'كتاخد', 'كتاخذ',
        'نبدل', 'نبدلو', 'نشري', 'نشريو', 'شراء', 'شري', 'شريت',
        // City names are not products: "التوصيل لكازا" asks about
        // delivery, it must not trigger a product lookup.
        'كازا', 'دار', 'بيضاء', 'رباط', 'مراكش', 'فاس', 'طنجة', 'أكادير',
        'اكادير', 'مكناس', 'وجدة', 'قنيطرة', 'تطوان', 'سلا', 'محمدية',
        'جديدة', 'عيون', 'بني', 'ملال', 'خريبكة', 'برشيد', 'آسفي', 'اسفي',
        'المغرب', 'مغرب',
        'prix', 'combien', 'coute', 'coûte', 'comment', 'commander',
        'avez', 'vous', 'est', 'ce', 'que', 'qui', 'le', 'la', 'les',
        'de', 'du', 'des', 'un', 'une', 'pour', 'je', 'veux', 'acheter',
        'livraison', 'delai', 'délai', 'paiement', 'disponible', 'stock',
        'bonjour', 'salut', 'svp', 'merci', 'عروض', 'برومو', 'تخفيضات', 'طلبية', 'ديالها', 'ديالو',
        'ديالهم', 'هاديك', 'هداك', 'هاداك',
    ];

    /**
     * Latin Darija / French question words that carry no product
     * meaning. "bghit sa3a" (I want a watch) must become a watch
     * lookup, not a lookup for "bghit".
     */
    protected const LATIN_STOPWORDS = [
        'bghit', 'bghiti', 'brit', 'briti', 'khasni', 'khasna', 'khassek',
        '7taj', 'htaj', '3tini', 'kan9lb', 'kan9leb', 'kanqleb', 'kanqaleb',
        'nbghi', 'bgha', 'bghaw', 'chhal', 'ch7al', 'shhal', 'taman',
        'kifach', 'kifache', 'wach', 'kayen', 'kayin', '3andkom', '3andek',
        '3endi', 'salam', 'marhba', 'afak', '3afak', 'merci', 'svp',
        'bonjour', 'salut', 'prix', 'combien', 'coute', 'commander',
        'acheter', 'veux', 'livraison', 'paiement', 'disponible', 'stock',
        'delai', 'dyal', 'dial', 'f', 'fi', 'mn', 'men', 'li', 'la', '3la',
        'wla', 'ila', 'hta', 'hadi', 'hada', 'haja', 'chi', 'chno', 'chnu',
        'fin', '3lach', 'kif', 'ach', 'mnin', 'm3a', 'bla', 'ghi', 'ghir',
        'bzaf', 'chwiya', 'daba', 'lyom', 'ghada', 'safi', 'wakha', 'ah',
        'chouf', 'chof', 'liya', 'dyali', 'diali', 'dyalha', 'dyalo',
        'weslat', 'wsalat', 'commande', 'comande', 'commandes', 'suivi',
        'promo', 'promos', 'promotion', 'solde', 'kayn', 'lyoum',
        'ih', 'oui', 'non', 'ahlan', 'saha', 'khouya', 'khti',
    ];

    /**
     * Latin Darija product words, transliterated to the words the
     * storefront actually indexes (Arabic / French / English).
     * The storefront does phrase matching and has no Latin-Darija
     * index: query=sa3a returns nothing, while query=ساعة,
     * query=montre and query=watch all return the smartwatches.
     * Only Darija spellings are keys here: French and English
     * words (montre, watch, lampe) already search fine and pass
     * through unchanged.
     *
     * Keyed by the accent-stripped lowercase form, so "saâa"
     * normalizes to "saaa" and matches.
     */
    protected const LATIN_PRODUCT_WORDS = [
        'sa3a' => ['ساعة', 'montre', 'watch'],
        'sa3at' => ['ساعة', 'montre', 'watch'],
        'saaa' => ['ساعة', 'montre', 'watch'],
        'smartwatch' => ['ساعة', 'montre', 'watch'],
        'tilifoun' => ['هاتف', 'téléphone', 'phone'],
        'telefon' => ['هاتف', 'téléphone', 'phone'],
        'tilifon' => ['هاتف', 'téléphone', 'phone'],
        'sam3a' => ['سماعة', 'casque', 'écouteur'],
        'sama3a' => ['سماعة', 'casque', 'écouteur'],
        'sama3at' => ['سماعة', 'casque', 'écouteur'],
        'kask' => ['سماعة', 'casque', 'écouteur'],
        'ecouteur' => ['سماعة', 'écouteur'],
        'chahen' => ['شاحن', 'chargeur', 'charger'],
        'batri' => ['بطارية', 'batterie', 'battery'],
        'bateria' => ['بطارية', 'batterie', 'battery'],
        'lamba' => ['مصباح', 'lampe', 'lamp'],
        'misbah' => ['مصباح', 'lampe', 'lamp'],
        'kamira' => ['كاميرا', 'caméra', 'camera'],
        'klavi' => ['clavier', 'keyboard'],
        'televizyon' => ['تلفاز', 'télévision', 'tv'],
        'tlaja' => ['ثلاجة', 'réfrigérateur', 'fridge'],
        'makina' => ['machine'],
        '3atr' => ['عطر', 'parfum', 'perfume'],
        'sbat' => ['حذاء', 'chaussure', 'shoes'],
        'sak' => ['حقيبة', 'sac', 'bag'],
        'ndader' => ['نظارة', 'lunettes', 'glasses'],
        'tomobil' => ['سيارة', 'voiture', 'car'],
        '7alaka' => ['حلاقة', 'rasoir'],
        'kahwa' => ['قهوة', 'cafetière', 'coffee'],
        'khallat' => ['خلاط', 'mixeur', 'blender'],
        'mro7a' => ['مروحة', 'ventilateur', 'fan'],
        'pc' => ['حاسوب', 'ordinateur', 'laptop'],
        'tab' => ['tablette', 'tablet'],
        'la3ba' => ['لعبة', 'jouet', 'toy'],
        'reveil' => ['منبه', 'réveil', 'alarm'],
        'baf' => ['مكبر', 'enceinte', 'speaker'],
        'clim' => ['مكيف', 'climatiseur'],
        'mikro' => ['ميكروويف', 'micro-onde', 'microwave'],
        'velo' => ['دراجة', 'vélo', 'bike'],
    ];

    /**
     * Strip Latin accents for lookup ("saâa" -> "saaa"). Arabic
     * text passes through untouched.
     */
    protected static function normalizeLatin(string $token): string
    {
        return (string) strtr($token, [
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a', 'ã' => 'a',
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
            'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o',
            'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ÿ' => 'y', 'ñ' => 'n',
        ]);
    }

    /**
     * Extract a Moroccan mobile number from a message, normalized
     * to the local 06/07 form. Accepts +212 / 00212 / 0 prefixes,
     * spaces, dots and dashes between digits, and Arabic-Indic
     * digits. Null when there is no plausible mobile number.
     */
    public static function extractPhone(string $message): ?string
    {
        $text = strtr($message, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);

        if (! preg_match('/(?:\+|00)?212[\s.\-]?([67](?:[\s.\-]?\d){8})|(?<![\d+])(0[67](?:[\s.\-]?\d){8})(?!\d)|(?<![\d+])([67](?:[\s.\-]?\d){8})(?!\d)/', $text, $matches)) {
            return null;
        }

        $digits = (string) preg_replace('/\D+/', '', $matches[0]);

        if (str_starts_with($digits, '00212')) {
            $digits = substr($digits, 5);
        } elseif (str_starts_with($digits, '212')) {
            $digits = substr($digits, 3);
        } elseif (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return strlen($digits) === 9 ? '0'.$digits : null;
    }

    /**
     * Is this message asking where an order is? Darija Latin and
     * Arabic, French and English: "chouf liya comande dyali fin
     * weslat", "فين وصلات الطلبية ديالي؟", "suivi de ma commande",
     * "بغيت نتبع الطلب". An order word plus a where/status word or
     * a phone number also counts. "كيفاش نطلب؟" (how to order) and
     * "comment commander" deliberately do not.
     */
    public static function isTrackingRequest(string $message): bool
    {
        $text = mb_strtolower($message, 'UTF-8');
        $text = str_replace("\u{0640}", '', $text);
        $clean = (string) preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text);
        $clean = (string) preg_replace('/\s+/u', ' ', trim($clean));
        $words = $clean === '' ? [] : explode(' ', $clean);
        $latinWords = array_map(
            static fn (string $word): string => self::normalizeLatin($word),
            $words
        );

        $hasWord = static fn (array $signals): bool => (bool) array_intersect($signals, $words)
            || (bool) array_intersect($signals, $latinWords);

        $hasStem = static function (array $stems) use ($clean): bool {
            foreach ($stems as $stem) {
                if (str_contains($clean, $stem)) {
                    return true;
                }
            }

            return false;
        };

        // Explicit tracking words, whatever else the message says.
        if ($hasWord([
            'تتبع', 'نتبع', 'الطلبية', 'طلبية', 'suivi', 'tracking',
            'weslat', 'wsalat', 'wslat', 'weselat',
        ]) || $hasStem(['تتبع', 'طلبية', 'فين وصل', 'fin weslat', 'fin wsalat'])) {
            return true;
        }

        $orderWord = $hasWord([
            'طلب', 'الطلب', 'comande', 'commande', 'commandes', 'order',
            'colis', 'كولية', 'الكولية', 'طرد', 'الطرد',
        ]) || $hasStem(['طلب ديالي', 'الطلب ديالي', 'comande dyali', 'commande dyali']);

        if (! $orderWord) {
            return false;
        }

        $statusWord = $hasWord([
            'فين', 'fin', 'وصل', 'وصلات', 'يوصل', 'الحالة', 'حالة',
            'statut', 'status', 'ou', 'où', 'chouf', 'chof', 'شوف',
            'تأكد', 'تاكد', 'confirme', 'confirmé',
        ]);

        return $statusWord || self::extractPhone($message) !== null;
    }

    /**
     * Is this message asking about offers/promotions? "شنو العروض؟",
     * "kayn chi promo lyoum?", "شنو عندكم اليوم؟".
     */
    public static function isOfferRequest(string $message): bool
    {
        $text = mb_strtolower($message, 'UTF-8');
        $clean = (string) preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text);
        $clean = (string) preg_replace('/\s+/u', ' ', trim($clean));
        $words = $clean === '' ? [] : explode(' ', $clean);
        $latinWords = array_map(
            static fn (string $word): string => self::normalizeLatin($word),
            $words
        );

        $hasWord = static fn (array $signals): bool => (bool) array_intersect($signals, $words)
            || (bool) array_intersect($signals, $latinWords);

        if ($hasWord([
            'عرض', 'العرض', 'عروض', 'العروض', 'برومو', 'بروموسيون',
            'تخفيض', 'تخفيضات', 'صفقة', 'promo', 'promos', 'promotion',
            'promotions', 'solde', 'soldes',
        ])) {
            return true;
        }

        // "شنو عندكم اليوم؟" / "chno 3andkom lyoum?" — what have
        // you got today, i.e. today's offers.
        return ($hasWord(['عندكم', '3andkom']) && $hasWord(['اليوم', 'lyoum', 'lyom']))
            || str_contains($clean, 'صفقة الليلة');
    }

    /**
     * The store's current offers, read live from the admin
     * promotion settings (PromotionService) so they stay correct
     * when Simo changes them — never hard-coded here.
     *
     * Hard rule (Simo, 2026-12-17): the DH thresholds and gift
     * prices stay hidden from customers, who discover them
     * themselves. Only the homepage's general wording is ever
     * returned ("توصيل مجاني على الطلبات المؤهلة"), plus the
     * buy-2 percent, which is public on the site. Threshold
     * values are read only to know an offer exists; they are
     * never put in a reply or in the Gemini prompt.
     *
     * @return array<int, string> Darija offer lines, empty when
     *                            promotions are off/unavailable
     */
    public function currentOffers(): array
    {
        try {
            $promotions = app(PromotionServiceInterface::class);

            if (! $promotions->isEnabled()) {
                return [];
            }

            $offers = [];

            if ($promotions->freeDeliveryThreshold() > 0) {
                $offers[] = 'توصيل مجاني على الطلبات المؤهلة';
            }

            if ($promotions->isBuy2Enabled() && $promotions->buy2DiscountPercent() > 0) {
                $percent = rtrim(rtrim(number_format($promotions->buy2DiscountPercent(), 2, '.', ''), '0'), '.');
                $groupSize = max(2, $promotions->buy2GroupSize());
                $offers[] = 'اشري '.($groupSize - 1).' وال'.($groupSize === 3 ? 'ثالث' : $groupSize)
                    .' ناقص '.$percent.'%';
            }

            foreach ($promotions->giftTiers() as $tier) {
                if (($tier['reward_type'] ?? 'product') === 'product') {
                    $offers[] = 'هدية مجانية مع الطلبات المؤهلة';
                    break;
                }
            }

            return $offers;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Offers answer without Gemini, in a friendly Darija tone.
     */
    protected function fallbackOffersReply(): string
    {
        $whatsapp = (string) config('jemla-chat.whatsapp_number', '0699659213');
        $offers = $this->currentOffers();

        if ($offers === []) {
            return 'ما عنديش عرض مؤكد اليوم. شوف العروض فالموقع jemlaenligne.com أو سول فواتساب '.$whatsapp.'.';
        }

        $lines = ['إيه، عندنا عروض زوينة اليوم:'];

        foreach ($offers as $offer) {
            $lines[] = '• '.$offer;
        }

        $lines[] = 'زيد المنتجات للسلة وغادي يبان ليك العرض اللي تستاهلو الطلب ديالك. '
            .'إلا بغيتي نعاونك تلقى شي منتج، قولي شنو كتقلب عليه.';

        return implode("\n", $lines);
    }

    /**
     * Clean the conversation history the widget sends: only
     * user/model turns, each capped, last 6 kept, total size
     * capped by dropping the oldest turns. History lives in the
     * visitor's browser only — it is never logged or stored here.
     *
     * @return array<int, array{role: string, text: string}>
     */
    public static function sanitizeHistory(array $history): array
    {
        $turns = [];

        foreach ($history as $turn) {
            if (! is_array($turn)) {
                continue;
            }

            $role = (string) ($turn['role'] ?? '');
            $text = trim((string) ($turn['text'] ?? ''));

            if (! in_array($role, ['user', 'model'], true) || $text === '') {
                continue;
            }

            $turns[] = [
                'role' => $role,
                'text' => mb_substr($text, 0, 1000, 'UTF-8'),
            ];
        }

        $turns = array_slice($turns, -6);

        while (count($turns) > 1
            && array_sum(array_map(
                static fn (array $turn): int => mb_strlen($turn['text'], 'UTF-8'),
                $turns
            )) > 4000) {
            array_shift($turns);
        }

        return array_values($turns);
    }

    /**
     * What the bot understood from a message, before it answers.
     *
     * Intents: product_search (a product need, with a keyword),
     * price (a product need plus a price question), delivery,
     * payment, how_to_order, exchange, offer, track_order,
     * greeting, vague (a want with no clear product — ask what they
     * mean instead of guessing), off_topic (nothing about the store).
     *
     * @return array{intent: string, keyword: ?string}
     */
    public static function understand(string $message): array
    {
        // Tracking first, before any product keyword: "chouf liya
        // comande 0664880065 dyali fin weslat" is an order question,
        // not a product search for "chouf comande dyali weslat".
        if (self::isTrackingRequest($message)) {
            return ['intent' => 'track_order', 'keyword' => null];
        }

        $keyword = self::extractKeyword($message);

        // Offers before product search, but only when no actual
        // product was named: "kayn chi promo lyoum?" is an offers
        // question, "بغيت ساعة عليها برومو" is a product question.
        if ($keyword === null && self::isOfferRequest($message)) {
            return ['intent' => 'offer', 'keyword' => null];
        }

        if ($keyword !== null) {
            $text = mb_strtolower($message, 'UTF-8');

            $asksPrice = str_contains($text, 'شحال') || str_contains($text, 'ثمن')
                || str_contains($text, 'prix') || str_contains($text, 'combien')
                || str_contains($text, 'taman') || str_contains($text, 'chhal')
                || str_contains($text, 'ch7al');

            return [
                'intent' => $asksPrice ? 'price' : 'product_search',
                'keyword' => $keyword,
            ];
        }

        $text = mb_strtolower($message, 'UTF-8');
        $text = str_replace("\u{0640}", '', $text);
        $clean = (string) preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text);
        $clean = (string) preg_replace('/\s+/u', ' ', trim($clean));
        $words = $clean === '' ? [] : explode(' ', $clean);
        $latinWords = array_map(
            static fn (string $word): string => self::normalizeLatin($word),
            $words
        );

        $hasWord = static function (array $signals) use ($words, $latinWords): bool {
            return (bool) array_intersect($signals, $words)
                || (bool) array_intersect($signals, $latinWords);
        };

        $hasStem = static function (array $stems) use ($clean): bool {
            foreach ($stems as $stem) {
                if (str_contains($clean, $stem)) {
                    return true;
                }
            }

            return false;
        };

        // Delivery: "التوصيل لكازا"، "شحال كتاخد التوصيل؟" — a city
        // name alone ("كازا؟") is also a delivery question.
        if ($hasWord(['توصيل', 'livraison', 'delai', 'délai', 'مدينة', 'مدن'])
            || $hasStem(['توصيل'])
            || $hasWord(['كازا', 'رباط', 'مراكش', 'فاس', 'طنجة', 'أكادير', 'اكادير', 'مكناس', 'وجدة', 'قنيطرة', 'تطوان', 'سلا', 'محمدية', 'جديدة', 'عيون', 'ملال', 'خريبكة', 'برشيد', 'آسفي', 'اسفي'])
        ) {
            return ['intent' => 'delivery', 'keyword' => null];
        }

        if ($hasWord(['الدفع', 'دفع', 'استلام', 'خلص', 'paiement', 'cod'])) {
            return ['intent' => 'payment', 'keyword' => null];
        }

        if ($hasWord(['تبديل', 'ارجاع', 'إرجاع', 'retour', 'échange'])
            || $hasStem(['بدل', 'رجع', 'رجاع'])
        ) {
            return ['intent' => 'exchange', 'keyword' => null];
        }

        if ($hasWord(['نطلب', 'نطلبو', 'طلب', 'نشري', 'نشريو', 'commander', 'طريقة'])) {
            return ['intent' => 'how_to_order', 'keyword' => null];
        }

        // Greeting only when the whole message is a greeting.
        $greetingWords = [
            'سلام', 'مرحبا', 'اهلا', 'أهلا', 'صباح', 'مساء', 'عليكم',
            'الخير', 'النور', 'salam', 'marhba', 'bonjour', 'salut',
            'saha', 'ahlan',
        ];

        if ($words !== [] && count(array_diff($words, $greetingWords)) === 0) {
            return ['intent' => 'greeting', 'keyword' => null];
        }

        // Vague: a want with no clear product ("بغيت شي حاجة"،
        // "شنو عندكم؟"). Ask what they mean instead of guessing a
        // product or sending them to WhatsApp.
        if ($hasWord([
            'بغيت', 'بغيتي', 'خصني', 'bghit', 'bghiti', 'brit', 'briti',
            'khasni', 'khasna', 'kan9lb', 'kan9leb', '3tini', 'عندكم',
            '3andkom', 'حاجة', 'haja', 'شي', 'chi',
        ])) {
            return ['intent' => 'vague', 'keyword' => null];
        }

        return ['intent' => 'off_topic', 'keyword' => null];
    }

    /**
     * Answer one visitor message.
     *
     * Think first (understand()), then act on that understanding:
     * only a product intent searches the storefront, a vague message
     * gets a clarifying question, and anything else is answered from
     * the fixed store facts. The message itself is never logged.
     *
     * @return array{reply: string, products: array<int, array{name: string, price: string, url: string, image: string, available: bool}>, ai_available: bool, intent: string}
     */
    public function chat(string $message, array $history = []): array
    {
        $history = self::sanitizeHistory($history);
        $understanding = self::understand($message);
        $intent = $understanding['intent'];
        $keyword = $understanding['keyword'];

        // Conversation memory: a bare phone number right after the
        // bot asked for the order phone is a tracking answer, not a
        // product search. Same when the visitor gave their number
        // earlier and only now asks where the order is.
        $phone = self::extractPhone($message);

        if ($intent !== 'track_order' && $phone !== null
            && ($this->botAskedForPhone($history) || $this->isMostlyPhone($message, $phone))) {
            $intent = 'track_order';
            $keyword = null;
        }

        if ($intent === 'track_order') {
            return $this->trackOrder($message, $history, $phone);
        }

        $products = in_array($intent, ['product_search', 'price'], true) && $keyword !== null
            ? $this->findProducts($keyword)
            : [];

        $reply = $this->askGemini($message, $products, $keyword, $intent, $history);

        if ($reply === null) {
            return [
                'reply' => $this->fallbackReply($message, $products, $keyword, $intent),
                'products' => $products,
                'ai_available' => false,
                'intent' => $intent,
            ];
        }

        return [
            'reply' => $reply,
            'products' => $products,
            'ai_available' => true,
            'intent' => $intent,
        ];
    }

    /**
     * Did the bot's last turn ask for the order phone number?
     */
    protected function botAskedForPhone(array $history): bool
    {
        foreach (array_reverse($history) as $turn) {
            if ($turn['role'] === 'model') {
                return str_contains($turn['text'], 'التيليفون اللي طلبتي بيه');
            }
        }

        return false;
    }

    /**
     * Is the message essentially just the phone number itself?
     */
    protected function isMostlyPhone(string $message, string $phone): bool
    {
        $rest = (string) preg_replace('/[^\p{L}]+/u', ' ', mb_strtolower($message, 'UTF-8'));
        $words = array_filter(explode(' ', trim($rest)));

        return count($words) <= 2;
    }

    /**
     * Order tracking, mirroring the site's public tracking page
     * (OrderTrackingController + StoreFeatureService): exact phone
     * match only, and the bot reveals no more than that page does —
     * order number, date, status, timeline, item names/quantities/
     * totals and grand total. Never name, address, city or the
     * full phone. Asking for the order phone is the one allowed
     * exception to the no-collect rule, exactly like the page.
     */
    protected function trackOrder(string $message, array $history, ?string $phone): array
    {
        $whatsapp = (string) config('jemla-chat.whatsapp_number', '0699659213');

        // The number may already be in the conversation.
        if ($phone === null) {
            foreach (array_reverse($history) as $turn) {
                if ($turn['role'] === 'user' && ($phone = self::extractPhone($turn['text'])) !== null) {
                    break;
                }
            }
        }

        if ($phone === null) {
            $ask = 'باش نشوف ليك الطلب ديالك، عطيني رقم التيليفون اللي طلبتي بيه (مثال: 0612345678).';

            $reply = $this->askGemini($message, [], null, 'track_order', $history, [
                'state' => 'needs_phone',
            ]);

            return [
                'reply' => $reply ?? $ask,
                'products' => [],
                'ai_available' => $reply !== null,
                'intent' => 'track_order',
            ];
        }

        $orders = $this->lookupOrders($phone);

        if ($orders === null) {
            // Tracking switched off in the admin, or lookup failed:
            // same answer the bot always gave, nothing invented.
            return [
                'reply' => 'باش تتبع طلبك، تواصل واتساب '.$whatsapp.' برقم التيليفون ديال الطلب، وغادي يعطيوك الحالة ديالو.',
                'products' => [],
                'ai_available' => false,
                'intent' => 'track_order',
            ];
        }

        $facts = [
            'state' => $orders === [] ? 'not_found' : 'found',
            'orders' => array_slice($orders, 0, 3),
            'total_orders' => count($orders),
        ];

        $reply = $this->askGemini($message, [], null, 'track_order', $history, $facts);

        return [
            'reply' => $reply ?? $this->fallbackTrackingReply($facts),
            'products' => [],
            'ai_available' => $reply !== null,
            'intent' => 'track_order',
        ];
    }

    /**
     * Latest orders for an exact phone match, through the same
     * service the tracking page uses. Null when tracking is off or
     * the lookup is unavailable.
     */
    protected function lookupOrders(string $phone): ?array
    {
        try {
            $features = app(StoreFeatureServiceInterface::class);

            if (! $features->isTrackingEnabled()) {
                return null;
            }

            return $features->findOrdersByPhone($phone);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Darija status label, same wording as the tracking page.
     */
    protected function statusLabel(array $order): string
    {
        return match ((string) ($order['status_key'] ?? '')) {
            'tracking_status_confirmed' => 'مؤكد',
            'tracking_status_out_for_delivery' => 'خرج للتوصيل',
            'tracking_status_delivered' => 'توصل',
            'tracking_status_canceled' => 'ملغي',
            'tracking_status_returned' => 'رجع',
            default => 'كيتسنى التأكيد',
        };
    }

    /**
     * Tracking answer without Gemini: verified order facts only.
     */
    protected function fallbackTrackingReply(array $facts): string
    {
        $whatsapp = (string) config('jemla-chat.whatsapp_number', '0699659213');

        if (($facts['state'] ?? '') !== 'found' || empty($facts['orders'])) {
            return 'ما لقيت حتى طلب بهاد الرقم. تأكد أنك عطيتيني رقم التيليفون اللي طلبتي بيه، '
                .'ولا تواصل معانا فواتساب '.$whatsapp.' وغادي نعاونوك.';
        }

        $lines = [];

        foreach ($facts['orders'] as $order) {
            $items = [];

            foreach ((array) ($order['items'] ?? []) as $item) {
                $items[] = $item['name'].' x'.$item['qty'];
            }

            $line = 'الطلب رقم '.$order['increment_id']
                .' (تطلب فـ '.$order['formatted_created_at'].'): '
                .'الحالة: '.$this->statusLabel($order).'.';

            if ($items !== []) {
                $line .= ' المنتجات: '.implode('، ', $items).'.';
            }

            $line .= ' المجموع: '.$order['formatted_grand_total'].'.';
            $lines[] = $line;
        }

        if (($facts['total_orders'] ?? 0) > count($facts['orders'])) {
            $lines[] = 'وعندك طلبات أخرى بنفس الرقم، شوفهم كاملين فصفحة تتبع الطلب فالموقع.';
        }

        $lines[] = 'إلا بغيتي شي توضيح آخر، تواصل واتساب '.$whatsapp.'.';

        return implode("\n", $lines);
    }

    /**
     * Turn a visitor question into a storefront search keyword.
     *
     * Returns null when the question carries no product meaning
     * (delivery, payment, ordering, exchange, greeting).
     */
    public static function extractKeyword(string $message): ?string
    {
        $text = mb_strtolower($message, 'UTF-8');

        // The tatweel (ـ) is a letter in Unicode, so strip it first.
        $text = str_replace("\u{0640}", '', $text);

        // Keep letters and digits only, in Arabic and Latin scripts.
        $text = (string) preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text);
        $text = (string) preg_replace('/\s+/u', ' ', $text);

        $tokens = [];

        foreach (explode(' ', trim($text)) as $token) {
            if ($token === '') {
                continue;
            }

            // Latin Darija first: strip want/question words ("bghit")
            // and transliterate product words ("sa3a" -> ساعة / montre
            // / watch) before any length check, so short words like
            // "pc" and "sak" still expand instead of being dropped.
            $latin = self::normalizeLatin($token);

            if (in_array($latin, self::LATIN_STOPWORDS, true)) {
                continue;
            }

            if (isset(self::LATIN_PRODUCT_WORDS[$latin])) {
                foreach (self::LATIN_PRODUCT_WORDS[$latin] as $word) {
                    if (! in_array($word, $tokens, true)) {
                        $tokens[] = $word;
                    }
                }

                continue;
            }

            // Strip the Arabic definite article: "المنتج" -> "منتج".
            if (mb_strlen($token, 'UTF-8') > 4 && str_starts_with($token, 'ال')) {
                $token = mb_substr($token, 2, null, 'UTF-8');
            }

            if (in_array($token, self::STOPWORDS, true)) {
                continue;
            }

            // A leading "ل" (for/to) or "و" (and) hides a stopword:
            // "لكازا" -> "كازا", "وكيفاش" -> "كيفاش", "والتوصيل" ->
            // "توصيل". Only the stopword check uses the stripped
            // form, so a real word like "لمبة" (lamp) is never damaged.
            if (mb_strlen($token, 'UTF-8') > 3 && preg_match('/^[ول]/u', $token)) {
                $bare = mb_substr($token, 1, null, 'UTF-8');

                if (str_starts_with($bare, 'ال')) {
                    $bare = mb_substr($bare, 2, null, 'UTF-8');
                }

                if (in_array($bare, self::STOPWORDS, true)) {
                    continue;
                }
            }

            if (mb_strlen($token, 'UTF-8') < 3) {
                continue;
            }

            // A phone number is not a product.
            if (preg_match('/^\d{6,}$/', $token)) {
                continue;
            }

            $tokens[] = $token;
        }

        if ($tokens === []) {
            return null;
        }

        // A bare "ساعة" is ambiguous (wall clock vs wristwatch), and
        // the storefront ranks the LED wall clock first for it. In a
        // shop chat a bare "ساعة" almost always means a wristwatch,
        // so expand it like Latin "sa3a": the per-word retry then
        // tries "montre" first and the watches headline. Only when
        // "ساعة" is the whole query — "ساعة حائط" keeps its own
        // meaning and must not expand.
        if ($tokens === ['ساعة'] || $tokens === ['ساعات']) {
            return 'ساعة montre watch';
        }

        return implode(' ', array_slice($tokens, 0, 4));
    }

    /**
     * Look a keyword up in the public storefront API.
     *
     * Tries the full keyword first, then each word on its own
     * (longest first) until something is found. Returns at most
     * 5 products, mapped to name / price / url / image / available.
     */
    public function findProducts(string $keyword): array
    {
        $words = array_filter(
            explode(' ', $keyword),
            static fn (string $word): bool => mb_strlen($word, 'UTF-8') >= 3
        );

        usort($words, static fn (string $a, string $b): int => mb_strlen($b, 'UTF-8') <=> mb_strlen($a, 'UTF-8'));

        $queries = array_values(array_unique(array_merge([$keyword], $words)));

        foreach ($queries as $query) {
            $products = $this->queryStorefront($query);

            if ($products !== []) {
                return $products;
            }
        }

        return [];
    }

    /**
     * One storefront API call. Empty array on any failure.
     */
    protected function queryStorefront(string $query): array
    {
        try {
            $response = Http::timeout(5)->get(
                rtrim((string) config('jemla-chat.storefront_base_url'), '/').'/api/products',
                ['query' => $query, 'limit' => 5]
            );
        } catch (\Throwable) {
            return [];
        }

        if (! $response->successful()) {
            return [];
        }

        $products = [];

        foreach ((array) $response->json('data', []) as $item) {
            if (! is_array($item) || empty($item['url_key'])) {
                continue;
            }

            $products[] = [
                'name' => (string) ($item['name'] ?? ''),
                'price' => (string) ($item['min_price'] ?? ''),
                'url' => rtrim((string) config('jemla-chat.storefront_base_url'), '/').'/'.(string) $item['url_key'],
                'image' => (string) ($item['base_image']['medium_image_url'] ?? ''),
                'available' => (bool) ($item['is_saleable'] ?? false),
            ];
        }

        return $products;
    }

    /**
     * Ask Gemini to phrase the answer. Null when there is no API
     * key or the call fails, so the caller falls back to facts.
     */
    protected function askGemini(string $message, array $products, ?string $keyword, string $intent, array $history = [], ?array $orderFacts = null): ?string
    {
        $apiKey = (string) config('jemla-chat.gemini_api_key');

        if ($apiKey === '') {
            return null;
        }

        $model = (string) config('jemla-chat.gemini_model', 'gemini-3.5-flash-lite');

        try {
            $response = Http::withHeaders(['x-goog-api-key' => $apiKey])
                ->timeout(20)
                ->post(
                    rtrim((string) config('jemla-chat.gemini_endpoint'), '/')."/{$model}:generateContent",
                    [
                        'system_instruction' => ['parts' => [['text' => $this->systemPrompt($products, $keyword, $intent, $orderFacts)]]],
                        'contents' => $this->geminiContents($history, $message),
                    ]
                );
        } catch (\Throwable) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $parts = (array) $response->json('candidates.0.content.parts', []);
        $text = '';

        foreach ($parts as $part) {
            $text .= (string) ($part['text'] ?? '');
        }

        $text = trim($text);

        return $text === '' ? null : $text;
    }

    /**
     * Conversation history plus the current message, as Gemini
     * contents. History is what the widget kept in the visitor's
     * browser (last 6 turns) — it lets follow-ups like "وشحال
     * التوصيل ديالها؟" refer to the product just discussed.
     * Consecutive same-role turns are merged and a leading model
     * turn is dropped, as Gemini expects alternating turns.
     */
    protected function geminiContents(array $history, string $message): array
    {
        // The customer's phone number never leaves the server:
        // Gemini phrases the answer, it does not need the number.
        $mask = static fn (string $text): string => (string) preg_replace(
            '/(?:\+|00)?212[\s.\-]?[67](?:[\s.\-]?\d){8}|(?<![\d+])0[67](?:[\s.\-]?\d){8}(?!\d)/',
            '06••••••••',
            $text
        );

        $message = $mask($message);
        $history = array_map(
            static fn (array $turn): array => ['role' => $turn['role'], 'text' => $mask($turn['text'])],
            $history
        );

        $contents = [];

        foreach ($history as $turn) {
            $last = count($contents) - 1;

            if ($last >= 0 && $contents[$last]['role'] === $turn['role']) {
                $contents[$last]['parts'][0]['text'] .= "\n".$turn['text'];
            } else {
                $contents[] = [
                    'role' => $turn['role'],
                    'parts' => [['text' => $turn['text']]],
                ];
            }
        }

        while ($contents !== [] && $contents[0]['role'] === 'model') {
            array_shift($contents);
        }

        $last = count($contents) - 1;

        if ($last >= 0 && $contents[$last]['role'] === 'user') {
            $contents[$last]['parts'][0]['text'] .= "\n".$message;
        } else {
            $contents[] = [
                'role' => 'user',
                'parts' => [['text' => $message]],
            ];
        }

        return array_values($contents);
    }

    /**
     * Fixed store facts plus the verified products for this question.
     * This is the only knowledge Gemini gets: anything not in here
     * must be answered with "I do not know, ask on WhatsApp".
     *
     * The prompt starts with a think step: before composing the
     * reply, the model must work out what the customer means (the
     * intent the service already classified), what product they
     * need, and which verified facts apply — and only then answer
     * from that understanding.
     */
    protected function systemPrompt(array $products, ?string $keyword, string $intent, ?array $orderFacts = null): string
    {
        $whatsapp = (string) config('jemla-chat.whatsapp_number', '0699659213');

        $intentLabels = [
            'product_search' => 'الزبون كيقلب على منتج',
            'price' => 'الزبون كيسول على ثمن منتج',
            'delivery' => 'الزبون كيسول على التوصيل',
            'payment' => 'الزبون كيسول على الدفع',
            'how_to_order' => 'الزبون كيسول كيفاش يطلب',
            'exchange' => 'الزبون كيسول على التبديل أو الإرجاع',
            'offer' => 'الزبون كيسول على عرض',
            'track_order' => 'الزبون بغا يتتبع طلبو',
            'greeting' => 'الزبون غير سلم',
            'vague' => 'الزبون ما وضحش شنو بغا',
            'off_topic' => 'السؤال خارج على المتجر',
        ];

        $prompt = 'انت مساعد متجر Jemla En Ligne (jemlaenligne.com) بالدارجة المغربية. '
            .'قبل ما تجاوب، فكر خطوة بخطوة: 1) شنو قصد الزبون؟ (النية: '.($intentLabels[$intent] ?? $intent).') '
            .'2) شنو المنتج المطلوب؟ ('.($keyword ?? 'ما كاين حتى منتج محدد').') '
            .'3) شنو الحقائق المؤكدة اللي عندك من القائمة لتحت؟ عاد جاوب من داك الفهم، وما تزيد والو من راسك. '
            .'الدفع 100% عند الاستلام: الزبون يخلص كاش عند الليفرور غير من بعد ما يستلم ويقلب الكولية. '
            .'التوصيل 24-48 ساعة فالمدن الكبرى و2-4 أيام فباقي المناطق، لجميع المدن ديال المغرب. '
            .'كنعيطو للزبون بالتيليفون نأكدو الطلب قبل ما نصيفطو. '
            .'الاستبدال ممكن فـ 7 أيام. '
            .'كيفاش يطلب: من لينك المنتج فالموقع أو عبر واتساب '.$whatsapp.'. '
            .'قواعد صارمة: ما تخترعش الثمن ولا التوفر ولا ثمن التوصيل ولا تخفيض ولا هدية. '
            .'ثمن التوصيل ما تعطيهش رقم ثابت، قول أنه كيبان فالطلب قبل ما يأكدو أو يسول فواتساب. '
            .'ما تطلبش الاسم ولا العنوان فالشات، وما تطلبش التيليفون إلا باش تتبع طلب موجود. '
            .'ما تأكدش الطلب براسك. '
            .'جاوب قصير وواضح، بلا مصطلحات تقنية.';

        $offers = $this->currentOffers();

        if ($offers !== []) {
            $prompt .= ' العروض الحالية ديال المتجر: '.implode('، ', $offers).'. '
                .'ملي الزبون يسول على العروض، جاوب بهاد العروض بنفس الصياغة العامة وبنبرة ودودة، واقترح عليه يشوف صفقة الليلة والتخفيضات فالموقع. '
                .'ممنوع تكشف عتبات الدرهم ولا ثمن الهدية، حتى إلا سولك عليهم مباشرة: قول أن العرض كيبان فالسلة ملي الطلب يكون مؤهل.';
        }

        if ($intent === 'vague') {
            $prompt .= ' الزبون ما وضحش شنو بغا: سولو سؤال توضيحي قصير شنو المنتج اللي كيقلب عليه (مثلا ساعة ذكية، سماعة، شاحن)، وما تقترحش منتج معين وما توجهوش لواتساب دابا.';
        }

        if ($intent === 'off_topic') {
            $prompt .= ' السؤال خارج على المتجر: قول باحترام أنك مساعد جملة غير، ووجهو لواتساب '.$whatsapp.'.';
        }

        if ($intent === 'track_order' && $orderFacts !== null) {
            if (($orderFacts['state'] ?? '') === 'needs_phone') {
                $prompt .= ' الزبون بغا يتتبع طلبو وباقي ما عطاش الرقم: سولو غير على رقم التيليفون اللي طلب بيه (مثال: 0612345678)، بلا اسم بلا عنوان.';
            } elseif (($orderFacts['state'] ?? '') === 'not_found') {
                $prompt .= ' الزبون عطى رقم التيليفون ديالو ديجا (مخفي عليك للخصوصية) وقلبنا بيه وما لقينا حتى طلب: قول ليه بصراحة ما لقينا حتى طلب بهاد الرقم، يتأكد من الرقم اللي طلب بيه، ولا يتواصل واتساب '.$whatsapp.'. ما تخترعش حتى حالة طلب.';
            } else {
                $prompt .= ' الزبون عطى رقم التيليفون ديالو ديجا (مخفي عليك للخصوصية) وقلبنا بيه ولقينا الطلبات ديالو. ما تسولوش على الرقم مرة أخرى. هادو هما الطلبات المؤكدة، عطيه الحالة ديال آخر طلب أولا ومن بعد الباقيين باختصار، وجاوب غير منهم وما تزيد حتى معلومة أخرى (لا اسم، لا عنوان، لا مدينة):';

                foreach ((array) ($orderFacts['orders'] ?? []) as $order) {
                    $items = [];

                    foreach ((array) ($order['items'] ?? []) as $item) {
                        $items[] = $item['name'].' x'.$item['qty'].' ('.$item['formatted_total'].')';
                    }

                    $prompt .= ' الطلب رقم '.$order['increment_id']
                        .'، تطلب فـ '.$order['formatted_created_at']
                        .'، الحالة: '.$this->statusLabel($order)
                        .($items !== [] ? '، المنتجات: '.implode('، ', $items) : '')
                        .'، المجموع: '.$order['formatted_grand_total'].'.';
                }

                if (($orderFacts['total_orders'] ?? 0) > count((array) ($orderFacts['orders'] ?? []))) {
                    $prompt .= ' وعندو طلبات أخرى بنفس الرقم، يقدر يشوفهم كاملين فصفحة تتبع الطلب فالموقع.';
                }
            }
        }

        if ($keyword !== null && $products === []) {
            $prompt .= ' ما لقيتش المنتج "'.$keyword.'" فالمتجر: قول للزبون ما لقيتوش ووجهو لواتساب '.$whatsapp.'.';
        }

        foreach ($products as $product) {
            $prompt .= ' منتج مؤكد: '.$product['name']
                .'، الثمن '.$product['price']
                .'، اللينك '.$product['url']
                .'، متوفر: '.($product['available'] ? 'نعم' : 'لا').'.';
        }

        return $prompt;
    }

    /**
     * Answer without Gemini: verified facts only, in Darija.
     *
     * The intent (from the think phase) decides the shape of the
     * answer: a vague message gets a clarifying question instead of
     * a wrong product, an off-topic message gets a polite redirect,
     * and only a product intent can show products.
     */
    protected function fallbackReply(string $message, array $products, ?string $keyword, string $intent): string
    {
        $whatsapp = (string) config('jemla-chat.whatsapp_number', '0699659213');

        if ($intent === 'vague') {
            return 'شنو بغيتي بالضبط؟ قولي ليا المنتج اللي كتقلب عليه — مثلا ساعة ذكية، سماعة، شاحن، ولا أي حاجة أخرى — وغادي نعاونك تلقاه.';
        }

        if ($intent === 'greeting') {
            return 'سلام! أنا مساعد جملة. سولني على أي منتج، الثمن، التوصيل، أو الدفع عند الاستلام. '
                .'الدفع 100% عند الاستلام، والتوصيل 24-48 ساعة فالمدن الكبرى و2-4 أيام فباقي المناطق.';
        }

        if ($intent === 'off_topic') {
            return 'أنا مساعد جملة غير، كنعاون غير فالمنتجات والطلب والتوصيل والدفع عند الاستلام. '
                .'إلا عندك سؤال على شي منتج ولا الطلب، سولني، ولا تواصل واتساب '.$whatsapp.'.';
        }

        if ($intent === 'track_order') {
            return 'باش نشوف ليك الطلب ديالك، عطيني رقم التيليفون اللي طلبتي بيه (مثال: 0612345678).';
        }

        if ($intent === 'offer') {
            return $this->fallbackOffersReply();
        }

        if ($keyword !== null && $products === []) {
            return 'ما لقيتش "'.$keyword.'" فالمتجر دابا. تواصل معانا فواتساب '.$whatsapp.' وغادي نعاونوك.';
        }

        if ($products !== []) {
            $first = $products[0];

            $reply = 'لقيت ليك: '.$first['name'].'، الثمن '.$first['price'].'.';

            if (! $first['available']) {
                $reply .= ' هاد المنتج ما متوفرش دابا.';
            }

            $reply .= ' للطلب: '.$first['url']
                .' أو تواصل واتساب '.$whatsapp.'. '
                .'الدفع عند الاستلام، والتوصيل 24-48 ساعة فالمدن الكبرى.';

            return $reply;
        }

        $faq = $this->fallbackFaqReply($message);

        if ($faq !== null) {
            return $faq;
        }

        return 'سلام! أنا مساعد جملة. سولني على أي منتج، الثمن، التوصيل، أو الدفع عند الاستلام. '
            .'الدفع 100% عند الاستلام، والتوصيل 24-48 ساعة فالمدن الكبرى و2-4 أيام فباقي المناطق. '
            .'للطلب أو لأي سؤال آخر، تواصل واتساب '.$whatsapp.'.';
    }

    /**
     * Fixed-fact answers for the common questions, used when Gemini
     * is unavailable. Only verified facts, nothing invented.
     */
    protected function fallbackFaqReply(string $message): ?string
    {
        $whatsapp = (string) config('jemla-chat.whatsapp_number', '0699659213');
        $text = mb_strtolower($message, 'UTF-8');

        if (str_contains($text, 'عرض') || str_contains($text, 'promo') || str_contains($text, 'برومو')) {
            return $this->fallbackOffersReply();
        }

        if (str_contains($text, 'بدل') || str_contains($text, 'رجع')) {
            return 'إيه، الاستبدال ممكن فـ 7 أيام من نهار تستلم المنتج. تواصل واتساب '.$whatsapp.' باش نعاونوك فالتبديل.';
        }

        if (str_contains($text, 'توصيل') || str_contains($text, 'كازا') || str_contains($text, 'مدينة')) {
            return 'التوصيل 24-48 ساعة فالمدن الكبرى و2-4 أيام فباقي المناطق، لجميع المدن ديال المغرب. '
                .'ثمن التوصيل كيبان فالطلب قبل ما تأكدو، أو سول فواتساب '.$whatsapp.'.';
        }

        if (str_contains($text, 'الدفع') || str_contains($text, 'استلام') || str_contains($text, 'خلص')) {
            return 'إيه، الدفع 100% عند الاستلام. كتخلص كاش عند الليفرور غير من بعد ما تستلم وتقلب الكولية.';
        }

        if (str_contains($text, 'نطلب') || str_contains($text, 'طلب') || str_contains($text, 'كيفاش')) {
            return 'باش تطلب: 1) دخل للينك ديال المنتج، 2) زيد للسلة وكمّل الطلب أو طلب عبر واتساب '.$whatsapp.'، '
                .'3) كنعيطو ليك نأكدو الطلب قبل ما نصيفطو، 4) تستلم وتخلص عند الاستلام.';
        }

        return null;
    }
}
