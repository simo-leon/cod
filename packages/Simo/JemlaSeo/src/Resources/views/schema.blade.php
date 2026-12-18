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
@endphp
<script type="application/ld+json">{!! json_encode($jemlaSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@if ($jemlaFaqSchema)
<script type="application/ld+json">{!! json_encode($jemlaFaqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endif
