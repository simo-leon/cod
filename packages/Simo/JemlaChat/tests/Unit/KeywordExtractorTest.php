<?php

use Simo\JemlaChat\Services\JemlaChatService;

it('extracts a product keyword from a Darija price question', function () {
    expect(JemlaChatService::extractKeyword('شحال ثمن الـ Walkie Talkie Baofeng؟ وكيفاش نطلبو؟'))
        ->toBe('walkie talkie baofeng');
});

it('extracts a keyword from a French question', function () {
    expect(JemlaChatService::extractKeyword('Combien coûte le mini projecteur ?'))
        ->toBe('mini projecteur');
});

it('returns null for a payment question', function () {
    expect(JemlaChatService::extractKeyword('واش الدفع عند الاستلام؟'))
        ->toBeNull();
});

it('returns null for a delivery question', function () {
    expect(JemlaChatService::extractKeyword('شحال كتاخد التوصيل لكازا؟'))
        ->toBeNull();
});

it('returns null for an exchange question', function () {
    expect(JemlaChatService::extractKeyword('بغيت نبدل منتج، واش ممكن؟'))
        ->toBeNull();
});

it('returns null for an offer question', function () {
    expect(JemlaChatService::extractKeyword('عندكم شي عرض اليوم؟'))
        ->toBeNull();
});

it('returns null for a greeting', function () {
    expect(JemlaChatService::extractKeyword('سلام'))
        ->toBeNull();
});

it('extracts a keyword from a buy intent', function () {
    expect(JemlaChatService::extractKeyword('بغيت نشري lampe solaire'))
        ->toBe('lampe solaire');
});
