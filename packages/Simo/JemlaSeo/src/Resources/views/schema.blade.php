@php
    $jemlaBaseUrl = rtrim(config('app.url') ?: url('/'), '/');
    $jemlaPhone = preg_replace('/\D+/', '', (string) core()->getConfigData('general.general.whatsapp.phone-number'));
    $jemlaSchema = \Simo\JemlaSeo\Services\SeoContent::schema(
        $jemlaBaseUrl,
        $jemlaPhone ? '+'.$jemlaPhone : null,
        trim((string) core()->getConfigData('general.general.contact-info.email')) ?: null,
        trim((string) core()->getConfigData('general.general.contact-info.address')) ?: null
    );

    $jemlaFaqSchema = null;
    if (preg_match('#^page/(jemla|vente-en-gros)$#', trim(request()->path(), '/'), $jemlaMatch)) {
        $jemlaFaqSchema = \Simo\JemlaSeo\Services\SeoContent::faqSchema($jemlaMatch[1], app()->getLocale());
    }

    /*
     * Canonical + hreflang on indexable pages only (home, product,
     * category, CMS page, contact, categories list) — never on
     * search, cart, checkout or account pages. URL forms match the
     * sitemap (?locale=ar|fr|en, x-default = fr).
     */
    $jemlaAlternateLinks = null;
    $jemlaRouteName = request()->route()?->getName();

    if (in_array($jemlaRouteName, [
        'shop.home.index',
        'shop.categories.index',
        'shop.home.contact_us',
        'shop.product_or_category.index',
        'shop.cms.page',
    ], true)) {
        $jemlaCmsUrlKeys = null;

        if ($jemlaRouteName === 'shop.cms.page') {
            try {
                $jemlaCmsPageId = \Illuminate\Support\Facades\DB::table('cms_page_translations')
                    ->where('url_key', request()->route('slug'))
                    ->value('cms_page_id');

                if ($jemlaCmsPageId) {
                    $jemlaCmsUrlKeys = \Illuminate\Support\Facades\DB::table('cms_page_translations')
                        ->where('cms_page_id', $jemlaCmsPageId)
                        ->whereIn('locale', \Simo\JemlaSeo\Services\SeoContent::LOCALES)
                        ->whereNotNull('url_key')
                        ->where('url_key', '<>', '')
                        ->pluck('url_key', 'locale')
                        ->all();
                }
            } catch (\Throwable $e) {
                $jemlaCmsUrlKeys = null;
            }
        }

        $jemlaAlternateLinks = \Simo\JemlaSeo\Services\SeoContent::alternateLinks(
            $jemlaBaseUrl,
            request()->path(),
            app()->getLocale(),
            $jemlaCmsUrlKeys,
            max(1, (int) request()->query('page', 1))
        );
    }
@endphp
@if ($jemlaAlternateLinks)
<link rel="canonical" href="{{ $jemlaAlternateLinks['canonical'] }}" />
@foreach ($jemlaAlternateLinks['alternates'] as $jemlaHreflang => $jemlaAlternateUrl)
<link rel="alternate" hreflang="{{ $jemlaHreflang }}" href="{{ $jemlaAlternateUrl }}" />
@endforeach
@endif
<script type="application/ld+json">{!! json_encode($jemlaSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@if ($jemlaFaqSchema)
<script type="application/ld+json">{!! json_encode($jemlaFaqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endif
