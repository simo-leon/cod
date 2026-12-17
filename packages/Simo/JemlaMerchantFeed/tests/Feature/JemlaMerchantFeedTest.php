<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    Cache::forget('jemla-merchant-feed:v1');
});

afterEach(function () {
    Cache::forget('jemla-merchant-feed:v1');
});

function merchantChannel(): object
{
    return DB::table('channels')
        ->join('locales', 'locales.id', '=', 'channels.default_locale_id')
        ->orderBy('channels.id')
        ->first(['channels.id', 'channels.code', 'locales.code as default_locale']);
}

function insertMerchantProduct(object $channel, string $urlKey, array $overrides = []): int
{
    $productId = DB::table('products')->insertGetId([
        'sku' => 'merchant-test-'.$urlKey,
        'type' => 'simple',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('product_flat')->insert(array_merge([
        'sku' => 'merchant-test-'.$urlKey,
        'type' => 'simple',
        'name' => 'Merchant test '.$urlKey,
        'short_description' => '<p>Short description '.$urlKey.'</p>',
        'description' => '<p>Long description '.$urlKey.'</p>',
        'url_key' => $urlKey,
        'price' => 199,
        'status' => 1,
        'visible_individually' => 1,
        'locale' => $channel->default_locale,
        'channel' => $channel->code,
        'product_id' => $productId,
        'created_at' => now(),
        'updated_at' => now(),
    ], $overrides));

    return $productId;
}

test('merchant feed is valid rss xml with google namespace items', function () {
    $channel = merchantChannel();

    $productId = insertMerchantProduct($channel, 'merchant-test-complete', [
        'price' => 399,
        'special_price' => 299,
    ]);

    DB::table('product_images')->insert([
        'type' => 'images',
        'path' => 'product/'.$productId.'/test.webp',
        'product_id' => $productId,
        'position' => 1,
    ]);

    $response = $this->get('/google-merchant-feed.xml');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/xml');

    $content = $response->getContent();
    $xml = simplexml_load_string($content);

    expect($xml)->not->toBeFalse()
        ->and($xml->getName())->toBe('rss')
        ->and($content)->toContain('xmlns:g="http://base.google.com/ns/1.0"')
        ->and($content)->toContain('<g:id>'.$productId.'</g:id>')
        ->and($content)->toContain('<g:title>Merchant test merchant-test-complete</g:title>')
        ->and($content)->toContain('<g:link>'.config('app.url').'/merchant-test-complete</g:link>')
        ->and($content)->toContain('<g:image_link>'.config('app.url').'/storage/product/'.$productId.'/test.webp</g:image_link>')
        ->and($content)->toContain('<g:price>399.00 MAD</g:price>')
        ->and($content)->toContain('<g:sale_price>299.00 MAD</g:sale_price>')
        ->and($content)->toContain('<g:availability>in_stock</g:availability>')
        ->and($content)->toContain('<g:condition>new</g:condition>')
        ->and($content)->toContain('<g:identifier_exists>no</g:identifier_exists>');
});

test('merchant feed skips products missing required fields and inactive ones', function () {
    $channel = merchantChannel();

    insertMerchantProduct($channel, 'merchant-test-no-image');
    insertMerchantProduct($channel, 'merchant-test-no-price', ['price' => null]);
    insertMerchantProduct($channel, 'merchant-test-inactive', ['status' => 0]);

    $noDescriptionId = insertMerchantProduct($channel, 'merchant-test-no-description', [
        'short_description' => null,
        'description' => null,
    ]);

    DB::table('product_images')->insert([
        'type' => 'images',
        'path' => 'product/'.$noDescriptionId.'/test.webp',
        'product_id' => $noDescriptionId,
        'position' => 1,
    ]);

    $response = $this->get('/google-merchant-feed.xml');

    $response->assertOk();

    $content = $response->getContent();

    expect($content)->not->toContain('merchant-test-no-image')
        ->and($content)->not->toContain('merchant-test-no-price')
        ->and($content)->not->toContain('merchant-test-inactive')
        ->and($content)->not->toContain('merchant-test-no-description')
        ->and((int) $response->headers->get('X-Feed-Skipped'))->toBeGreaterThanOrEqual(3);
});
