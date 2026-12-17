<?php

namespace Simo\JemlaMerchantFeed\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Simo\JemlaMerchantFeed\Services\MerchantFeedService;
use Throwable;

/**
 * Serves /google-merchant-feed.xml for Google Merchant Center
 * scheduled fetch. Generated XML is cached gzipped with a TTL so a
 * fetch never regenerates it and the file-cache footprint stays
 * tiny. Item/skip counts ride along as response headers so the feed
 * health is checkable with a plain curl -I.
 */
class MerchantFeedController
{
    public function feed(MerchantFeedService $service): Response
    {
        try {
            $cached = Cache::remember(
                'jemla-merchant-feed:v1',
                (int) config('jemla-merchant-feed.cache_ttl', 21600),
                function () use ($service): array {
                    $result = $service->build();

                    return [
                        'xml' => gzcompress($result['xml'], 6),
                        'included' => $result['included'],
                        'skipped' => $result['skipped'],
                    ];
                }
            );

            $xml = gzuncompress($cached['xml']);
            $included = $cached['included'];
            $skipped = $cached['skipped'];
        } catch (Throwable) {
            $result = $service->build();
            $xml = $result['xml'];
            $included = $result['included'];
            $skipped = $result['skipped'];
        }

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
            'Cache-Control' => 'public, max-age=3600',
            'X-Feed-Items' => (string) $included,
            'X-Feed-Skipped' => (string) array_sum($skipped),
        ]);
    }
}
