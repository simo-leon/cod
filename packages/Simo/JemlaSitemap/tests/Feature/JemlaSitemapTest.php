<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    foreach (['index', 'pages', 'products-1', 'products-2'] as $key) {
        Cache::forget('jemla-sitemap:v1:'.$key);
    }
});

afterEach(function () {
    foreach (['index', 'pages', 'products-1', 'products-2'] as $key) {
        Cache::forget('jemla-sitemap:v1:'.$key);
    }
});

function sitemapChannel(): object
{
    $channel = DB::table('channels')
        ->join('locales', 'locales.id', '=', 'channels.default_locale_id')
        ->orderBy('channels.id')
        ->first(['channels.id', 'channels.code', 'locales.code as default_locale']);

    $channel->locales = DB::table('channel_locales')
        ->join('locales', 'locales.id', '=', 'channel_locales.locale_id')
        ->where('channel_locales.channel_id', $channel->id)
        ->pluck('locales.code')
        ->all();

    return $channel;
}

function insertFlatProduct(object $channel, string $urlKey, int $status, int $visible): void
{
    $productId = DB::table('products')->insertGetId([
        'sku' => 'sitemap-test-'.$urlKey,
        'type' => 'simple',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('product_flat')->insert([
        'sku' => 'sitemap-test-'.$urlKey,
        'type' => 'simple',
        'name' => 'Sitemap test '.$urlKey,
        'url_key' => $urlKey,
        'status' => $status,
        'visible_individually' => $visible,
        'locale' => $channel->default_locale,
        'channel' => $channel->code,
        'product_id' => $productId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

test('sitemap index is valid xml listing pages and product files', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/xml');

    $xml = simplexml_load_string($response->getContent());

    expect($xml)->not->toBeFalse()
        ->and($xml->getName())->toBe('sitemapindex');

    $locs = [];

    foreach ($xml->sitemap as $sitemap) {
        $locs[] = (string) $sitemap->loc;
        expect((string) $sitemap->lastmod)->toMatch('/^\d{4}-\d{2}-\d{2}$/');
    }

    expect($locs)->toContain(config('app.url').'/sitemap-pages.xml')
        ->and($locs)->toContain(config('app.url').'/sitemap-products-1.xml');
});

test('pages sitemap contains homepage with hreflang alternates', function () {
    $channel = sitemapChannel();

    $response = $this->get('/sitemap-pages.xml');

    $response->assertOk();

    $content = $response->getContent();
    $xml = simplexml_load_string($content);

    expect($xml)->not->toBeFalse()
        ->and($xml->getName())->toBe('urlset')
        ->and($content)->toContain('<loc>'.config('app.url').'/?locale='.$channel->default_locale.'</loc>')
        ->and($content)->toContain('hreflang="x-default" href="'.config('app.url').'/?locale='.$channel->default_locale.'"');

    foreach ($channel->locales as $locale) {
        expect($content)->toContain('hreflang="'.$locale.'"');
    }
});

test('products sitemap includes active visible products and excludes inactive or invisible ones', function () {
    $channel = sitemapChannel();

    insertFlatProduct($channel, 'sitemap-test-active', 1, 1);
    insertFlatProduct($channel, 'sitemap-test-inactive', 0, 1);
    insertFlatProduct($channel, 'sitemap-test-invisible', 1, 0);

    $response = $this->get('/sitemap-products-1.xml');

    $response->assertOk();

    $content = $response->getContent();
    $xml = simplexml_load_string($content);

    expect($xml)->not->toBeFalse()
        ->and($xml->getName())->toBe('urlset')
        ->and($content)->toContain('<loc>'.config('app.url').'/sitemap-test-active?locale='.$channel->default_locale.'</loc>')
        ->and($content)->toContain('hreflang="x-default" href="'.config('app.url').'/sitemap-test-active?locale='.$channel->default_locale.'"')
        ->and($content)->not->toContain('sitemap-test-inactive')
        ->and($content)->not->toContain('sitemap-test-invisible');

    foreach ($channel->locales as $locale) {
        expect($content)->toContain('/sitemap-test-active?locale='.$locale);
    }
});

test('product sitemap page beyond the last file returns 404', function () {
    $this->get('/sitemap-products-999.xml')->assertNotFound();
});
