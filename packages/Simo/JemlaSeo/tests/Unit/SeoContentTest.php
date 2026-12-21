<?php

use Simo\JemlaSeo\Services\SeoContent;

test('home seo exists in ar/fr/en with brand terms', function () {
    $seo = SeoContent::homeSeo();

    expect(array_keys($seo))->toBe(['ar', 'fr', 'en'])
        ->and($seo['ar']['meta_title'])->toContain('جملة أونلاين')
        ->and($seo['fr']['meta_title'])->toContain('Jemla En Ligne')
        ->and($seo['en']['meta_description'])->toContain('Cash on delivery');
});

test('wholesale page is honest coming-soon with no invented prices', function () {
    $pages = SeoContent::pages()['vente-en-gros'];

    expect($pages['ar']['page_title'])->toContain('قريباً')
        ->and($pages['fr']['page_title'])->toContain('bientôt')
        ->and($pages['en']['page_title'])->toContain('coming soon');

    foreach ($pages as $page) {
        expect($page['html_content'])->not->toMatch('/\d+\s*(DH|درهم|MAD)/');
    }
});

test('schema has organization alternate names and website search', function () {
    $schema = SeoContent::schema('https://jemlaenligne.com', '+212699659213', 'support@jemlaenligne.com', 'Rue Mohammed VI, Mzalia Mall, Sahat Ennasr, Derb Omar, Casablanca, Maroc');

    expect($schema['@graph'][0]['alternateName'])->toContain('جملة أونلاين')
        ->and($schema['@graph'][1]['potentialAction']['@type'])->toBe('SearchAction')
        ->and(SeoContent::faqSchema('jemla', 'ar')['@type'])->toBe('FAQPage')
        ->and(SeoContent::faqSchema('unknown', 'ar'))->toBeNull();
});

test('category meta is unique per name and locale', function () {
    expect(SeoContent::categoryMeta('ar', 'المنزل')['meta_title'])->toContain('المنزل')
        ->and(SeoContent::categoryMeta('fr', 'Maison')['meta_title'])->toContain('Jemla En Ligne');
});

test('alternate links match sitemap url forms with fr x-default', function () {
    $links = SeoContent::alternateLinks('https://jemlaenligne.com', 'maison', 'ar');

    expect($links['canonical'])->toBe('https://jemlaenligne.com/maison?locale=ar')
        ->and($links['alternates'])->toBe([
            'ar' => 'https://jemlaenligne.com/maison?locale=ar',
            'fr' => 'https://jemlaenligne.com/maison?locale=fr',
            'en' => 'https://jemlaenligne.com/maison?locale=en',
            'x-default' => 'https://jemlaenligne.com/maison?locale=fr',
        ]);

    $home = SeoContent::alternateLinks('https://jemlaenligne.com/', '/', 'fr');
    expect($home['canonical'])->toBe('https://jemlaenligne.com/?locale=fr');

    $paged = SeoContent::alternateLinks('https://jemlaenligne.com', 'maison', 'en', null, 3);
    expect($paged['canonical'])->toBe('https://jemlaenligne.com/maison?locale=en&page=3');
});

test('cms alternate links use per-locale url keys and skip missing locales', function () {
    $links = SeoContent::alternateLinks('https://jemlaenligne.com', 'page/faq', 'fr', [
        'ar' => 'faq',
        'fr' => 'faq',
    ]);

    expect($links['canonical'])->toBe('https://jemlaenligne.com/page/faq?locale=fr')
        ->and($links['alternates'])->not->toHaveKey('en')
        ->and($links['alternates']['x-default'])->toBe('https://jemlaenligne.com/page/faq?locale=fr');
});
