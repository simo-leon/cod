<?php

use App\Services\Promotions\PromotionServiceInterface;
use App\Services\StoreFeatures\StoreFeatureServiceInterface;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

uses(TestCase::class);

function fakeBaofengStorefront(): array
{
    return [
        'data' => [[
            'id' => 4,
            'sku' => 'D00pdMCJVP',
            'name' => 'Talkie-walkie portable Baofeng BF-888S – Radio bidirectionnelle UHF PMR (pack de 2)',
            'url_key' => 'bf-888s-talkie',
            'min_price' => '399.00DH',
            'is_saleable' => true,
            'base_image' => [
                'medium_image_url' => 'https://jemlaenligne.com/cache/medium/product/4/R1gLNRUUM19FJYD3nWHGCkSGQWqDxmVBI3Tb0fsc.webp',
            ],
        ]],
    ];
}

function fakeGeminiReply(string $text): array
{
    return [
        'candidates' => [[
            'content' => ['parts' => [['text' => $text]]],
        ]],
    ];
}

function fakeWatchStorefront(): array
{
    return [
        'data' => [
            [
                'id' => 100,
                'sku' => 'WATCH-TEST',
                'name' => 'Montre Connectée Ultra 2 Big avec Bracelet Supplémentaire (Beige et Orange)',
                'url_key' => 'montre-connectee-ultra-2-big-avec-bracelet-supplementaire-biege-et-orange',
                'min_price' => '169.00DH',
                'is_saleable' => true,
                'base_image' => [
                    'medium_image_url' => 'https://jemlaenligne.com/cache/medium/product/100/test.webp',
                ],
            ],
            [
                'id' => 101,
                'sku' => 'WATCH-TEST-2',
                'name' => 'Montre connectée W18 avec écran 1,92 pouce',
                'url_key' => 'montre-connectee-w18-avec-ecran-192-pouce',
                'min_price' => '125.00DH',
                'is_saleable' => true,
                'base_image' => [
                    'medium_image_url' => 'https://jemlaenligne.com/cache/medium/product/101/test.webp',
                ],
            ],
        ],
    ];
}

function fakeTrackingService(array $orders): void
{
    $features = Mockery::mock(StoreFeatureServiceInterface::class);
    $features->shouldReceive('isTrackingEnabled')->andReturn(true);
    $features->shouldReceive('findOrdersByPhone')->andReturn($orders);
    app()->instance(StoreFeatureServiceInterface::class, $features);
}

function fakeOrderArray(): array
{
    return [
        'id' => 42,
        'increment_id' => '000000042',
        'status' => 'out_for_delivery',
        'status_key' => 'tracking_status_out_for_delivery',
        'step' => 2,
        'created_at' => now(),
        'formatted_created_at' => '16/12/2026 10:30',
        'grand_total' => 399.0,
        'formatted_grand_total' => '399.00DH',
        'items' => [[
            'name' => 'Talkie-walkie portable Baofeng BF-888S',
            'qty' => 1,
            'price' => 399.0,
            'formatted_price' => '399.00DH',
            'total' => 399.0,
            'formatted_total' => '399.00DH',
            'image' => null,
        ]],
        'timeline' => [],
    ];
}

function fakePromotionsService(): void
{
    $promotions = Mockery::mock(PromotionServiceInterface::class);
    $promotions->shouldReceive('isEnabled')->andReturn(true);
    $promotions->shouldReceive('freeDeliveryThreshold')->andReturn(299.0);
    $promotions->shouldReceive('isBuy2Enabled')->andReturn(true);
    $promotions->shouldReceive('buy2DiscountPercent')->andReturn(19.0);
    $promotions->shouldReceive('buy2GroupSize')->andReturn(3);
    $promotions->shouldReceive('giftTiers')->andReturn([
        ['tier' => 1, 'threshold' => 499.0, 'max_price' => 49.0, 'reward_type' => 'product', 'coupon_amount' => 0.0],
    ]);
    app()->instance(PromotionServiceInterface::class, $promotions);
}

it('answers "bghit sa3a" with the real smartwatches instead of the WhatsApp fallback', function () {
    config(['jemla-chat.gemini_api_key' => null]);

    // Only real watch words hit; the literal Latin "sa3a" and the
    // full expanded phrase must not. This proves the transliteration
    // plus the per-word retry is what finds the watches.
    Http::fake([
        'jemlaenligne.com/*' => function ($request) {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $params);

            return in_array($params['query'] ?? '', ['ساعة', 'montre', 'watch'], true)
                ? Http::response(fakeWatchStorefront(), 200)
                : Http::response(['data' => []], 200);
        },
    ]);

    $response = $this->postJson('/api/jemla-chat', ['message' => 'bghit sa3a']);

    $response->assertOk();
    $response->assertJsonPath('ai_available', false);
    $response->assertJsonPath('intent', 'product_search');
    $response->assertJsonPath('products.0.price', '169.00DH');
    $response->assertJsonPath('products.0.url', 'https://jemlaenligne.com/montre-connectee-ultra-2-big-avec-bracelet-supplementaire-biege-et-orange');
    $response->assertJsonPath('products.1.price', '125.00DH');
    expect($response->json('reply'))->toContain('169');
    expect($response->json('reply'))->not->toContain('ما لقيتش');
});

it('answers the Baofeng question with the verified price and link', function () {
    config(['jemla-chat.gemini_api_key' => 'test-key']);

    Http::fake([
        'jemlaenligne.com/*' => Http::response(fakeBaofengStorefront(), 200),
        'generativelanguage.googleapis.com/*' => Http::response(fakeGeminiReply(
            'Pack de 2 Walkie Talkie Baofeng BF-888S داير 399 درهم. للطلب: https://jemlaenligne.com/bf-888s-talkie'
        ), 200),
    ]);

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'شحال ثمن الـ Walkie Talkie Baofeng؟ وكيفاش نطلبو؟',
    ]);

    $response->assertOk();
    $response->assertJsonPath('ai_available', true);
    $response->assertJsonPath('products.0.price', '399.00DH');
    $response->assertJsonPath('products.0.url', 'https://jemlaenligne.com/bf-888s-talkie');
    expect($response->json('reply'))->toContain('399');
    expect($response->json('reply'))->toContain('bf-888s-talkie');
});

it('answers the payment question from the fixed store facts', function () {
    config(['jemla-chat.gemini_api_key' => 'test-key']);

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response(fakeGeminiReply(
            'إيه، الدفع 100% عند الاستلام.'
        ), 200),
    ]);

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'واش الدفع عند الاستلام؟',
    ]);

    $response->assertOk();
    $response->assertJsonPath('products', []);
    $response->assertJsonPath('ai_available', true);
    $response->assertJsonPath('intent', 'payment');
    expect($response->json('reply'))->toContain('عند الاستلام');

    // No product question, so the storefront API must not be called.
    Http::assertNotSent(function ($request) {
        return str_contains($request->url(), 'jemlaenligne.com/api/products');
    });
});

it('falls back to verified facts and WhatsApp when Gemini is not configured', function () {
    config(['jemla-chat.gemini_api_key' => null]);

    Http::fake([
        'jemlaenligne.com/*' => Http::response(fakeBaofengStorefront(), 200),
    ]);

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'شحال ثمن الـ Walkie Talkie Baofeng؟',
    ]);

    $response->assertOk();
    $response->assertJsonPath('ai_available', false);
    $response->assertJsonPath('products.0.price', '399.00DH');
    expect($response->json('reply'))->toContain('399');
    expect($response->json('reply'))->toContain('واتساب');
});

it('says the product was not found and points to WhatsApp when the API returns nothing', function () {
    config(['jemla-chat.gemini_api_key' => null]);

    Http::fake([
        'jemlaenligne.com/*' => Http::response(['data' => []], 200),
    ]);

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'شحال ثمن طيارة بدون طيار X500؟',
    ]);

    $response->assertOk();
    $response->assertJsonPath('products', []);
    $response->assertJsonPath('ai_available', false);
    expect($response->json('reply'))->toContain('ما لقيتش');
    expect($response->json('reply'))->toContain('واتساب');
});

it('rejects an empty message and a message over 500 characters', function () {
    $this->postJson('/api/jemla-chat', ['message' => ''])
        ->assertStatus(422);

    $this->postJson('/api/jemla-chat', ['message' => str_repeat('a', 501)])
        ->assertStatus(422);
});

it('rate limits a second request within 2 seconds from the same IP', function () {
    config(['jemla-chat.gemini_api_key' => null]);

    Http::fake([
        'jemlaenligne.com/*' => Http::response(['data' => []], 200),
    ]);

    $this->postJson('/api/jemla-chat', ['message' => 'سلام'])
        ->assertOk();

    $this->postJson('/api/jemla-chat', ['message' => 'سلام'])
        ->assertStatus(429);
});

it('answers the delivery question with fixed facts when Gemini is not configured', function () {
    config(['jemla-chat.gemini_api_key' => null]);

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'شحال كتاخد التوصيل لكازا؟',
    ]);

    $response->assertOk();
    $response->assertJsonPath('ai_available', false);
    $response->assertJsonPath('intent', 'delivery');
    expect($response->json('reply'))->toContain('24-48');
    expect($response->json('reply'))->not->toContain('399');
});

it('answers the exchange question with the 7-day rule when Gemini is not configured', function () {
    config(['jemla-chat.gemini_api_key' => null]);

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'بغيت نبدل منتج، واش ممكن؟',
    ]);

    $response->assertOk();
    expect($response->json('reply'))->toContain('7 أيام');
});

it('answers the offers question with the real offers, thresholds hidden', function () {
    config(['jemla-chat.gemini_api_key' => null]);
    fakePromotionsService();

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'شنو العروض عندكم؟',
    ]);

    $response->assertOk();
    $response->assertJsonPath('intent', 'offer');
    expect($response->json('reply'))->toContain('توصيل مجاني على الطلبات المؤهلة');
    expect($response->json('reply'))->toContain('اشري 2 والثالث ناقص 19%');
    expect($response->json('reply'))->toContain('هدية مجانية مع الطلبات المؤهلة');
    expect($response->json('reply'))->not->toContain('299');
    expect($response->json('reply'))->not->toContain('499');
});

it('answers a Latin Darija promo question with the real offers, thresholds hidden', function () {
    config(['jemla-chat.gemini_api_key' => null]);
    fakePromotionsService();

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'kayn chi promo lyoum?',
    ]);

    $response->assertOk();
    $response->assertJsonPath('intent', 'offer');
    $response->assertJsonPath('products', []);
    expect($response->json('reply'))->toContain('19%');
    expect($response->json('reply'))->not->toContain('299');
    expect($response->json('reply'))->not->toContain('499');
});

it('renders the chat widget on the shop homepage', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('jemla-chat-widget', false);
    $response->assertSee('مساعد جملة', false);
});

it('renders the shop homepage without the floating WhatsApp widget', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('jemla-chat-widget', false);
    $response->assertDontSee('wa-floating-widget', false);
    $response->assertDontSee('wa-popup', false);
    $response->assertDontSee('sendWaWidgetMessage', false);
});

it('asks a clarifying question for a vague message instead of guessing a product', function () {
    config(['jemla-chat.gemini_api_key' => null]);

    Http::fake([
        'jemlaenligne.com/*' => Http::response(['data' => []], 200),
    ]);

    $response = $this->postJson('/api/jemla-chat', ['message' => 'بغيت شي حاجة']);

    $response->assertOk();
    $response->assertJsonPath('ai_available', false);
    $response->assertJsonPath('intent', 'vague');
    $response->assertJsonPath('products', []);
    expect($response->json('reply'))->toContain('شنو بغيتي');
    expect($response->json('reply'))->not->toContain('ما لقيتش');

    // A vague message must not trigger a product search at all.
    Http::assertNotSent(function ($request) {
        return str_contains($request->url(), 'jemlaenligne.com/api/products');
    });
});

it('answers a greeting as a greeting, not as off-topic', function () {
    config(['jemla-chat.gemini_api_key' => null]);

    $response = $this->postJson('/api/jemla-chat', ['message' => 'سلام']);

    $response->assertOk();
    $response->assertJsonPath('intent', 'greeting');
    expect($response->json('reply'))->toContain('سلام! أنا مساعد جملة');
});

it('politely redirects an off-topic question instead of searching products', function () {
    config(['jemla-chat.gemini_api_key' => null]);

    $response = $this->postJson('/api/jemla-chat', ['message' => 'شنو الطقس اليوم؟']);

    $response->assertOk();
    $response->assertJsonPath('intent', 'off_topic');
    $response->assertJsonPath('products', []);
    expect($response->json('reply'))->toContain('مساعد جملة غير');
    expect($response->json('reply'))->toContain('واتساب');
});

it('asks for the order phone when tracking without a number', function () {
    config(['jemla-chat.gemini_api_key' => null]);

    $response = $this->postJson('/api/jemla-chat', ['message' => 'بغيت نتبع الطلب ديالي']);

    $response->assertOk();
    $response->assertJsonPath('intent', 'track_order');
    $response->assertJsonPath('products', []);
    expect($response->json('reply'))->toContain('رقم التيليفون اللي طلبتي بيه');
});

it('renders the widget blade with the chat button, panel and WhatsApp fallback', function () {
    $html = (string) view('jemla-chat::widget')->render();

    expect($html)->toContain('jemla-chat-widget');
    expect($html)->toContain('مساعد جملة');
    expect($html)->toContain('/api/jemla-chat');
    expect($html)->toContain('wa.me/212699659213');
    expect($html)->toContain('مساعد جملة كيفكر');
    expect($html)->toContain('jemla-chat-thinking');
    expect($html)->toContain('conversation');
    expect($html)->toContain('history: history');
    expect($html)->toContain('فين وصلات الطلبية ديالي؟');
    // Always bottom-left (categories drawer opens from the right),
    // above the drawer overlay (z-20) but below drawer content
    // (z-[1000]) so it never covers the open drawer.
    expect($html)->toContain('left:24px');
    expect($html)->toContain('z-index:30');
    expect($html)->not->toContain('z-index:9998');
    expect($html)->not->toContain('GEMINI_API_KEY');
    expect($html)->not->toContain('generativelanguage.googleapis.com');
});

it('tracks an order by phone with its real status, no product search', function () {
    config(['jemla-chat.gemini_api_key' => null]);
    fakeTrackingService([fakeOrderArray()]);

    Http::fake([
        'jemlaenligne.com/*' => Http::response(['data' => []], 200),
    ]);

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'chouf liya comande 0664880065 dyali fin weslat',
    ]);

    $response->assertOk();
    $response->assertJsonPath('intent', 'track_order');
    $response->assertJsonPath('products', []);
    expect($response->json('reply'))->toContain('000000042');
    expect($response->json('reply'))->toContain('خرج للتوصيل');
    expect($response->json('reply'))->toContain('399.00DH');
    expect($response->json('reply'))->not->toContain('ما لقيتش "chouf');

    Http::assertNotSent(function ($request) {
        return str_contains($request->url(), 'jemlaenligne.com/api/products');
    });
});

it('says no order was found for an unknown tracking phone and gives WhatsApp', function () {
    config(['jemla-chat.gemini_api_key' => null]);
    fakeTrackingService([]);

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'فين وصلات الطلبية ديالي؟ رقمي 0612345678',
    ]);

    $response->assertOk();
    $response->assertJsonPath('intent', 'track_order');
    expect($response->json('reply'))->toContain('ما لقيت حتى طلب بهاد الرقم');
    expect($response->json('reply'))->toContain('واتساب');
});

it('accepts a bare phone number after asking for it, using conversation history', function () {
    config(['jemla-chat.gemini_api_key' => null]);
    fakeTrackingService([fakeOrderArray()]);

    $response = $this->postJson('/api/jemla-chat', [
        'message' => '0664880065',
        'history' => [
            ['role' => 'user', 'text' => 'فين وصلات الطلبية ديالي؟'],
            ['role' => 'model', 'text' => 'باش نشوف ليك الطلب ديالك، عطيني رقم التيليفون اللي طلبتي بيه (مثال: 0612345678).'],
        ],
    ]);

    $response->assertOk();
    $response->assertJsonPath('intent', 'track_order');
    expect($response->json('reply'))->toContain('خرج للتوصيل');
});

it('passes conversation history to Gemini so follow-ups keep context', function () {
    config(['jemla-chat.gemini_api_key' => 'test-key']);
    fakePromotionsService();

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response(fakeGeminiReply(
            'التوصيل ديال Ultra 2 Big كياخد 24-48 ساعة فالمدن الكبرى، وثمن التوصيل كيبان فالطلب.'
        ), 200),
    ]);

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'وشحال التوصيل ديالها؟',
        'history' => [
            ['role' => 'user', 'text' => 'bghit sa3a'],
            ['role' => 'model', 'text' => 'لقيت ليك Montre Connectée Ultra 2 Big، الثمن 169.00DH.'],
        ],
    ]);

    $response->assertOk();
    $response->assertJsonPath('ai_available', true);
    $response->assertJsonPath('intent', 'delivery');
    expect($response->json('reply'))->toContain('Ultra 2 Big');

    Http::assertSent(function ($request) {
        if (! str_contains($request->url(), 'generativelanguage.googleapis.com')) {
            return false;
        }

        $contents = $request->data()['contents'] ?? [];

        return count($contents) === 3
            && $contents[0]['role'] === 'user'
            && str_contains($contents[0]['parts'][0]['text'], 'bghit sa3a')
            && $contents[1]['role'] === 'model'
            && str_contains($contents[1]['parts'][0]['text'], 'Ultra 2 Big')
            && $contents[2]['role'] === 'user'
            && str_contains($contents[2]['parts'][0]['text'], 'التوصيل ديالها');
    });
});

it('rejects invalid conversation history', function () {
    $this->postJson('/api/jemla-chat', [
        'message' => 'سلام',
        'history' => [['role' => 'system', 'text' => 'hack']],
    ])->assertStatus(422);

    $this->postJson('/api/jemla-chat', [
        'message' => 'سلام',
        'history' => array_fill(0, 7, ['role' => 'user', 'text' => 'x']),
    ])->assertStatus(422);
});
