<?php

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

it('does not invent an offer when Gemini is not configured', function () {
    config(['jemla-chat.gemini_api_key' => null]);

    $response = $this->postJson('/api/jemla-chat', [
        'message' => 'عندكم شي عرض اليوم؟',
    ]);

    $response->assertOk();
    expect($response->json('reply'))->toContain('ما عنديش عرض مؤكد');
    expect($response->json('reply'))->toContain('واتساب');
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

it('renders the widget blade with the chat button, panel and WhatsApp fallback', function () {
    $html = (string) view('jemla-chat::widget')->render();

    expect($html)->toContain('jemla-chat-widget');
    expect($html)->toContain('مساعد جملة');
    expect($html)->toContain('/api/jemla-chat');
    expect($html)->toContain('wa.me/212699659213');
    expect($html)->not->toContain('GEMINI_API_KEY');
    expect($html)->not->toContain('generativelanguage.googleapis.com');
});
