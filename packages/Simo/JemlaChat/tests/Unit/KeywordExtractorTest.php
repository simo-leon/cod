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

it('transliterates Latin Darija "bghit sa3a" to watch search words', function () {
    expect(JemlaChatService::extractKeyword('bghit sa3a'))
        ->toBe('ساعة montre watch');
});

it('transliterates a bare Latin Darija "sa3a"', function () {
    expect(JemlaChatService::extractKeyword('sa3a'))
        ->toBe('ساعة montre watch');
});

it('transliterates "saâa" with an accent to watch search words', function () {
    expect(JemlaChatService::extractKeyword('saâa'))
        ->toBe('ساعة montre watch');
});

it('extracts "ساعة montre watch" from Arabic "بغيت ساعة"', function () {
    expect(JemlaChatService::extractKeyword('بغيت ساعة'))
        ->toBe('ساعة montre watch');
});

it('does not expand "ساعة" when the query names a wall clock', function () {
    expect(JemlaChatService::extractKeyword('بغيت ساعة حائط'))
        ->toBe('ساعة حائط');
});

it('passes the English word "watch" through unchanged', function () {
    expect(JemlaChatService::extractKeyword('watch'))
        ->toBe('watch');
});

it('transliterates other Latin Darija product words', function () {
    expect(JemlaChatService::extractKeyword('bghit tilifoun'))
        ->toBe('هاتف téléphone phone');
    expect(JemlaChatService::extractKeyword('bghit sam3a'))
        ->toBe('سماعة casque écouteur');
    expect(JemlaChatService::extractKeyword('bghit chahen'))
        ->toBe('شاحن chargeur charger');
});
