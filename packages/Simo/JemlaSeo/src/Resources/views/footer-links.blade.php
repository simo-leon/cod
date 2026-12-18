@php
    $jemlaLocale = in_array(app()->getLocale(), ['ar', 'fr', 'en'], true) ? app()->getLocale() : 'fr';
    $jemlaLinks = [
        'ar' => [
            ['/page/jemla?locale=ar', 'شنو هي جملة أونلاين؟'],
            ['/page/vente-en-gros?locale=ar', 'البيع بالجملة — قريباً'],
            ['/maison?locale=ar', 'منتجات المنزل'],
            ['/outils-pratiques?locale=ar', 'أدوات عملية'],
            ['/beaute-et-soins?locale=ar', 'الجمال والعناية'],
            ['/mode-et-accessoires?locale=ar', 'الموضة والإكسسوارات'],
            ['/nos-promos?locale=ar', 'تخفيضاتنا'],
        ],
        'fr' => [
            ['/page/jemla?locale=fr', 'Qui est Jemla En Ligne ?'],
            ['/page/vente-en-gros?locale=fr', 'Vente en gros — bientôt'],
            ['/maison?locale=fr', 'Maison'],
            ['/outils-pratiques?locale=fr', 'Outils pratiques'],
            ['/beaute-et-soins?locale=fr', 'Beauté et soins'],
            ['/mode-et-accessoires?locale=fr', 'Mode et accessoires'],
            ['/nos-promos?locale=fr', 'Nos promos'],
        ],
        'en' => [
            ['/page/jemla?locale=en', 'What is Jemla En Ligne?'],
            ['/page/vente-en-gros?locale=en', 'Wholesale — coming soon'],
            ['/maison?locale=en', 'Home'],
            ['/outils-pratiques?locale=en', 'Practical tools'],
            ['/beaute-et-soins?locale=en', 'Beauty and care'],
            ['/mode-et-accessoires?locale=en', 'Fashion and accessories'],
            ['/nos-promos?locale=en', 'Our deals'],
        ],
    ][$jemlaLocale];
@endphp
<nav aria-label="Jemla En Ligne" style="display:flex;flex-wrap:wrap;gap:8px 20px;justify-content:center;padding:18px 16px 4px;font-size:13px">
    @foreach ($jemlaLinks as [$jemlaUrl, $jemlaLabel])
        <a href="{{ $jemlaUrl }}" style="color:inherit;text-decoration:none;opacity:.85">{{ $jemlaLabel }}</a>
    @endforeach
</nav>
