<?php

use Simo\JemlaChat\Services\JemlaChatService;

it('understands a Latin Darija product want as product_search', function () {
    expect(JemlaChatService::understand('bghit sa3a'))
        ->toBe(['intent' => 'product_search', 'keyword' => 'ساعة montre watch']);
});

it('understands a price question as price', function () {
    expect(JemlaChatService::understand('شحال ثمن الـ Walkie Talkie Baofeng؟'))
        ->toBe(['intent' => 'price', 'keyword' => 'walkie talkie baofeng']);
});

it('understands a delivery question as delivery, with no product lookup', function () {
    expect(JemlaChatService::understand('شحال كتاخد التوصيل لكازا؟'))
        ->toBe(['intent' => 'delivery', 'keyword' => null]);
});

it('understands a payment question as payment', function () {
    expect(JemlaChatService::understand('واش الدفع عند الاستلام؟'))
        ->toBe(['intent' => 'payment', 'keyword' => null]);
});

it('understands an exchange question as exchange', function () {
    expect(JemlaChatService::understand('بغيت نبدل منتج، واش ممكن؟'))
        ->toBe(['intent' => 'exchange', 'keyword' => null]);
});

it('understands an offer question as offer', function () {
    expect(JemlaChatService::understand('عندكم شي عرض اليوم؟'))
        ->toBe(['intent' => 'offer', 'keyword' => null]);
});

it('understands a how-to-order question as how_to_order', function () {
    expect(JemlaChatService::understand('كيفاش نطلب؟'))
        ->toBe(['intent' => 'how_to_order', 'keyword' => null]);
});

it('understands a tracking question as track_order', function () {
    expect(JemlaChatService::understand('بغيت نتبع الطلب ديالي'))
        ->toBe(['intent' => 'track_order', 'keyword' => null]);
});

it('understands a vague want as vague, not as a product', function () {
    expect(JemlaChatService::understand('بغيت شي حاجة'))
        ->toBe(['intent' => 'vague', 'keyword' => null]);
    expect(JemlaChatService::understand('شنو عندكم؟'))
        ->toBe(['intent' => 'vague', 'keyword' => null]);
});

it('understands a greeting as greeting', function () {
    expect(JemlaChatService::understand('سلام'))
        ->toBe(['intent' => 'greeting', 'keyword' => null]);
    expect(JemlaChatService::understand('سلام عليكم'))
        ->toBe(['intent' => 'greeting', 'keyword' => null]);
});

it('understands an off-topic question as off_topic', function () {
    expect(JemlaChatService::understand('شنو الطقس اليوم؟'))
        ->toBe(['intent' => 'off_topic', 'keyword' => null]);
});

it('does not mistake a product question that also mentions delivery for delivery only', function () {
    expect(JemlaChatService::understand('بغيت ساعة والتوصيل لكازا؟'))
        ->toBe(['intent' => 'product_search', 'keyword' => 'ساعة montre watch']);
});

it('understands Simo\'s Latin Darija tracking question as track_order, not a product search', function () {
    expect(JemlaChatService::understand('chouf liya comande 0664880065 dyali fin weslat'))
        ->toBe(['intent' => 'track_order', 'keyword' => null]);
    expect(JemlaChatService::understand('فين وصلات الطلبية ديالي؟'))
        ->toBe(['intent' => 'track_order', 'keyword' => null]);
    expect(JemlaChatService::understand('suivi de ma commande'))
        ->toBe(['intent' => 'track_order', 'keyword' => null]);
    expect(JemlaChatService::understand('بغيت نتبع الطلب ديالي 0612345678'))
        ->toBe(['intent' => 'track_order', 'keyword' => null]);
});

it('does not mistake how-to-order for tracking', function () {
    expect(JemlaChatService::understand('كيفاش نطلب؟')['intent'])->toBe('how_to_order');
    expect(JemlaChatService::understand('comment commander')['intent'])->toBe('how_to_order');
    expect(JemlaChatService::understand('bghit sa3a')['intent'])->toBe('product_search');
});

it('extracts Moroccan phone numbers in local and international forms', function () {
    expect(JemlaChatService::extractPhone('comande 0664880065 dyali'))->toBe('0664880065');
    expect(JemlaChatService::extractPhone('+212 664-880-065'))->toBe('0664880065');
    expect(JemlaChatService::extractPhone('00212664880065'))->toBe('0664880065');
    expect(JemlaChatService::extractPhone('رقمي 07 12 34 56 78'))->toBe('0712345678');
    expect(JemlaChatService::extractPhone('bghit sa3a b 169 dh'))->toBeNull();
    expect(JemlaChatService::extractPhone('سلام'))->toBeNull();
});

it('understands a delivery follow-up as delivery, with no garbage keyword', function () {
    expect(JemlaChatService::understand('وشحال التوصيل ديالها؟'))
        ->toBe(['intent' => 'delivery', 'keyword' => null]);
});

it('sanitizes conversation history to the last 6 valid turns', function () {
    $history = JemlaChatService::sanitizeHistory([
        ['role' => 'system', 'text' => 'ignore me'],
        ['role' => 'user', 'text' => 'bghit sa3a'],
        ['role' => 'model', 'text' => ''],
        ['role' => 'model', 'text' => 'Ultra 2 Big 169DH'],
        'garbage',
    ]);

    expect($history)->toBe([
        ['role' => 'user', 'text' => 'bghit sa3a'],
        ['role' => 'model', 'text' => 'Ultra 2 Big 169DH'],
    ]);
});
