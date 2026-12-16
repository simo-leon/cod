<?php

namespace Simo\JemlaSitemap\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Dynamic XML sitemap for Jemla En Ligne.
 *
 * /sitemap.xml            sitemap index
 * /sitemap-pages.xml      homepage + categories + CMS pages
 * /sitemap-products-N.xml active, visible products, chunked
 *
 * Every URL is emitted once per channel locale with hreflang alternates
 * (x-default = channel default locale, fr on this store). Locale URLs
 * use the store's real ?locale= form, verified live for home, category,
 * product and CMS pages. Product url_keys come from the default-locale
 * product_flat rows: the ar/en flat rows mostly have no url_key, and
 * /{url_key}?locale=ar|en serves the translated page.
 *
 * Generated XML is cached gzipped with a TTL (a few hundred KB per
 * file), so crawler hits are cheap and the file-cache footprint stays
 * tiny. Queries select only url_key/slug + updated_at.
 */
class SitemapController
{
    /**
     * Sitemap index listing the child sitemaps.
     */
    public function index(): Response
    {
        return $this->cached('index', function (): string {
            $channel = $this->channel();
            $perFile = $this->perFile();
            $productCount = $this->productsQuery($channel)->count();
            $fileCount = max(1, (int) ceil($productCount / $perFile));

            $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
                .'<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

            $xml .= $this->indexEntry(
                $this->baseUrl().'/sitemap-pages.xml',
                $this->pagesLastmod($channel)
            );

            for ($page = 1; $page <= $fileCount; $page++) {
                $xml .= $this->indexEntry(
                    $this->baseUrl().'/sitemap-products-'.$page.'.xml',
                    $this->productsChunkLastmod($channel, $page, $perFile)
                );
            }

            return $xml.'</sitemapindex>'."\n";
        });
    }

    /**
     * Homepage, category and CMS page URLs.
     */
    public function pages(): Response
    {
        return $this->cached('pages', function (): string {
            $channel = $this->channel();
            $base = $this->baseUrl();
            $xml = $this->urlsetOpen();

            $xml .= $this->localizedEntries(
                $this->localeUrls($channel, fn (string $locale): string => $base.'/?locale='.$locale),
                $this->pagesLastmod($channel),
                $channel
            );

            $categories = DB::table('categories')
                ->join('category_translations', function ($join) use ($channel) {
                    $join->on('category_translations.category_id', '=', 'categories.id')
                        ->where('category_translations.locale', $channel->default_locale);
                })
                ->where('categories.status', 1)
                ->where('categories.id', '<>', $channel->root_category_id)
                ->whereNotNull('category_translations.slug')
                ->where('category_translations.slug', '<>', '')
                ->orderBy('categories.id')
                ->get(['category_translations.slug', 'categories.updated_at']);

            foreach ($categories as $category) {
                $xml .= $this->localizedEntries(
                    $this->localeUrls($channel, fn (string $locale): string => $base.'/'.$category->slug.'?locale='.$locale),
                    $this->lastmod($category->updated_at),
                    $channel
                );
            }

            $cmsPages = DB::table('cms_pages')
                ->join('cms_page_channels', 'cms_page_channels.cms_page_id', '=', 'cms_pages.id')
                ->where('cms_page_channels.channel_id', $channel->id)
                ->orderBy('cms_pages.id')
                ->get(['cms_pages.id', 'cms_pages.updated_at']);

            $translations = DB::table('cms_page_translations')
                ->whereIn('cms_page_id', $cmsPages->pluck('id'))
                ->whereIn('locale', $channel->locales)
                ->whereNotNull('url_key')
                ->where('url_key', '<>', '')
                ->get(['cms_page_id', 'locale', 'url_key'])
                ->groupBy('cms_page_id');

            foreach ($cmsPages as $page) {
                $alternates = [];

                foreach ($translations->get($page->id, collect()) as $translation) {
                    $alternates[$translation->locale] = $base.'/page/'.$translation->url_key.'?locale='.$translation->locale;
                }

                if ($alternates === []) {
                    continue;
                }

                $xml .= $this->localizedEntries($alternates, $this->lastmod($page->updated_at), $channel);
            }

            return $xml.'</urlset>'."\n";
        });
    }

    /**
     * One chunk of active, visible product URLs.
     */
    public function products(int $page): Response
    {
        $channel = $this->channel();
        $perFile = $this->perFile();
        $productCount = $this->productsQuery($channel)->count();
        $fileCount = max(1, (int) ceil($productCount / $perFile));

        if ($page < 1 || $page > $fileCount) {
            // Plain response, not abort(): these routes run without the
            // web middleware, so the shop error view (which needs the
            // session error bag) cannot render here.
            return response('Not Found', 404, ['Content-Type' => 'text/plain']);
        }

        return $this->cached('products-'.$page, function () use ($channel, $page, $perFile): string {
            $base = $this->baseUrl();
            $xml = $this->urlsetOpen();

            $products = $this->productsQuery($channel)
                ->orderBy('product_id')
                ->offset(($page - 1) * $perFile)
                ->limit($perFile)
                ->get(['url_key', 'updated_at']);

            foreach ($products as $product) {
                $xml .= $this->localizedEntries(
                    $this->localeUrls($channel, fn (string $locale): string => $base.'/'.$product->url_key.'?locale='.$locale),
                    $this->lastmod($product->updated_at),
                    $channel
                );
            }

            return $xml.'</urlset>'."\n";
        });
    }

    /**
     * Active, individually visible products with a url_key, from the
     * default-locale flat rows (ar/en flat url_keys are mostly empty).
     */
    private function productsQuery(object $channel): Builder
    {
        return DB::table('product_flat')
            ->where('channel', $channel->code)
            ->where('locale', $channel->default_locale)
            ->where('status', 1)
            ->where('visible_individually', 1)
            ->whereNotNull('url_key')
            ->where('url_key', '<>', '')
            ->whereNull('parent_id');
    }

    /**
     * Latest updated_at inside one product chunk, for the index.
     */
    private function productsChunkLastmod(object $channel, int $page, int $perFile): string
    {
        $chunk = $this->productsQuery($channel)
            ->orderBy('product_id')
            ->offset(($page - 1) * $perFile)
            ->limit($perFile)
            ->select('updated_at');

        return $this->lastmod(DB::query()->fromSub($chunk, 'chunk')->max('updated_at'));
    }

    /**
     * Latest category/CMS updated_at, for the pages sitemap + index.
     */
    private function pagesLastmod(object $channel): string
    {
        $latest = collect([
            DB::table('categories')->max('updated_at'),
            DB::table('cms_pages')->max('updated_at'),
        ])->filter()->max();

        return $this->lastmod($latest);
    }

    /**
     * The store channel with its default locale first, then the other
     * channel locales (fr, ar, en on this store).
     */
    private function channel(): object
    {
        $channel = DB::table('channels')
            ->join('locales', 'locales.id', '=', 'channels.default_locale_id')
            ->orderBy('channels.id')
            ->first([
                'channels.id',
                'channels.code',
                'channels.root_category_id',
                'locales.code as default_locale',
            ]);

        $locales = DB::table('channel_locales')
            ->join('locales', 'locales.id', '=', 'channel_locales.locale_id')
            ->where('channel_locales.channel_id', $channel->id)
            ->pluck('locales.code')
            ->all();

        $channel->locales = array_values(array_unique(array_merge(
            [$channel->default_locale],
            $locales
        )));

        return $channel;
    }

    /**
     * Map of locale => URL for every channel locale.
     */
    private function localeUrls(object $channel, callable $urlFor): array
    {
        $urls = [];

        foreach ($channel->locales as $locale) {
            $urls[$locale] = $urlFor($locale);
        }

        return $urls;
    }

    /**
     * One <url> entry per locale, each carrying every hreflang
     * alternate plus x-default (the default-locale URL).
     */
    private function localizedEntries(array $alternates, string $lastmod, object $channel): string
    {
        $xDefault = $alternates[$channel->default_locale] ?? reset($alternates);

        $links = '';

        foreach ($alternates as $locale => $url) {
            $links .= '<xhtml:link rel="alternate" hreflang="'.$this->escape($locale).'" href="'.$this->escape($url).'"/>';
        }

        $links .= '<xhtml:link rel="alternate" hreflang="x-default" href="'.$this->escape($xDefault).'"/>';

        $xml = '';

        foreach ($alternates as $url) {
            $xml .= '<url><loc>'.$this->escape($url).'</loc>'.$links
                .'<lastmod>'.$lastmod.'</lastmod></url>'."\n";
        }

        return $xml;
    }

    private function indexEntry(string $loc, string $lastmod): string
    {
        return '<sitemap><loc>'.$this->escape($loc).'</loc><lastmod>'.$lastmod.'</lastmod></sitemap>'."\n";
    }

    private function urlsetOpen(): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" '
            .'xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";
    }

    /**
     * Serve generated XML from the gzipped cache, building it on a miss.
     * Cache failures fall back to direct generation.
     */
    private function cached(string $key, callable $build): Response
    {
        try {
            $compressed = Cache::remember(
                'jemla-sitemap:v1:'.$key,
                (int) config('jemla-sitemap.cache_ttl', 86400),
                fn (): string => gzcompress($build(), 6)
            );

            $xml = gzuncompress($compressed);
        } catch (Throwable) {
            $xml = $build();
        }

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    private function perFile(): int
    {
        return max(1, (int) config('jemla-sitemap.per_file', 2000));
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('app.url'), '/');
    }

    private function lastmod(mixed $updatedAt): string
    {
        return $updatedAt
            ? Carbon::parse($updatedAt)->toDateString()
            : now()->toDateString();
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
