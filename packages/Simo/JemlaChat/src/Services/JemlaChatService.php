<?php

namespace Simo\JemlaChat\Services;

use Illuminate\Support\Facades\Http;

/**
 * Jemla customer chatbot logic.
 *
 * One question in, one answer out. The answer is built only from
 * verified facts: the public storefront API for products, and the
 * fixed store facts in the system prompt. Gemini only phrases the
 * answer in Darija; it never invents a price, a stock level, a
 * delivery fee or a discount.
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
        'سول', 'منتج', 'المنتج', 'سلام', 'مرحبا', 'اهلا', 'أهلا', 'عافاك',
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
        'bonjour', 'salut', 'svp', 'merci',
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
     * Answer one visitor message.
     *
     * @return array{reply: string, products: array<int, array{name: string, price: string, url: string, image: string, available: bool}>, ai_available: bool}
     */
    public function chat(string $message): array
    {
        $keyword = self::extractKeyword($message);

        $products = $keyword !== null
            ? $this->findProducts($keyword)
            : [];

        $reply = $this->askGemini($message, $products, $keyword);

        if ($reply === null) {
            return [
                'reply' => $this->fallbackReply($message, $products, $keyword),
                'products' => $products,
                'ai_available' => false,
            ];
        }

        return [
            'reply' => $reply,
            'products' => $products,
            'ai_available' => true,
        ];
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
            // "لكازا" -> "كازا", "وكيفاش" -> "كيفاش". Only the
            // stopword check uses the stripped form, so a real word
            // like "لمبة" (lamp) is never damaged.
            if (mb_strlen($token, 'UTF-8') > 3 && preg_match('/^[ول]/u', $token)) {
                $bare = mb_substr($token, 1, null, 'UTF-8');

                if (in_array($bare, self::STOPWORDS, true)) {
                    continue;
                }
            }

            if (mb_strlen($token, 'UTF-8') < 3) {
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
    protected function askGemini(string $message, array $products, ?string $keyword): ?string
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
                        'system_instruction' => ['parts' => [['text' => $this->systemPrompt($products, $keyword)]]],
                        'contents' => [['parts' => [['text' => $message]]]],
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
     * Fixed store facts plus the verified products for this question.
     * This is the only knowledge Gemini gets: anything not in here
     * must be answered with "I do not know, ask on WhatsApp".
     */
    protected function systemPrompt(array $products, ?string $keyword): string
    {
        $whatsapp = (string) config('jemla-chat.whatsapp_number', '0699659213');

        $prompt = 'انت مساعد متجر Jemla En Ligne (jemlaenligne.com) بالدارجة المغربية. '
            .'الدفع 100% عند الاستلام: الزبون يخلص كاش عند الليفرور غير من بعد ما يستلم ويقلب الكولية. '
            .'التوصيل 24-48 ساعة فالمدن الكبرى و2-4 أيام فباقي المناطق، لجميع المدن ديال المغرب. '
            .'كنعيطو للزبون بالتيليفون نأكدو الطلب قبل ما نصيفطو. '
            .'الاستبدال ممكن فـ 7 أيام. '
            .'كيفاش يطلب: من لينك المنتج فالموقع أو عبر واتساب '.$whatsapp.'. '
            .'قواعد صارمة: ما تخترعش الثمن ولا التوفر ولا ثمن التوصيل ولا تخفيض ولا هدية. '
            .'ثمن التوصيل ما تعطيهش رقم ثابت، قول أنه كيبان فالطلب قبل ما يأكدو أو يسول فواتساب. '
            .'ما تطلبش الاسم ولا التيليفون ولا العنوان فالشات. '
            .'ما تأكدش الطلب براسك. '
            .'جاوب قصير وواضح، بلا مصطلحات تقنية.';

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
     */
    protected function fallbackReply(string $message, array $products, ?string $keyword): string
    {
        $whatsapp = (string) config('jemla-chat.whatsapp_number', '0699659213');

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

        if (str_contains($text, 'عرض')) {
            return 'ما عنديش عرض مؤكد اليوم. شوف العروض فالموقع jemlaenligne.com أو سول فواتساب '.$whatsapp.'.';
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
