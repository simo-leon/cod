<?php

namespace Simo\JemlaSeo\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Simo\JemlaSeo\Services\SeoContent;

/**
 * Applies Jemla SEO content (idempotent, safe to re-run):
 * homepage meta (channel_translations.home_seo), category meta +
 * main-category intros, and the brand / wholesale-coming-soon CMS
 * pages in ar/fr/en. Everything stays admin-editable afterwards.
 */
class ApplyJemlaSeo extends Command
{
    protected $signature = 'jemla-seo:apply';

    protected $description = 'Apply Jemla En Ligne SEO meta + brand/wholesale CMS pages (ar/fr/en)';

    public function handle(): int
    {
        $channelId = (int) (DB::table('channels')->value('id') ?? 1);

        $this->applyHomeSeo($channelId);
        $this->applyCategoryMeta();
        $this->applyPages($channelId);

        Cache::flush();

        $this->info('Jemla SEO applied.');

        return self::SUCCESS;
    }

    protected function applyHomeSeo(int $channelId): void
    {
        foreach (SeoContent::homeSeo() as $locale => $seo) {
            $updated = DB::table('channel_translations')
                ->where('channel_id', $channelId)
                ->where('locale', $locale)
                ->update(['home_seo' => json_encode($seo, JSON_UNESCAPED_UNICODE)]);

            $this->line("home_seo {$locale}: {$updated} row(s)");
        }
    }

    protected function applyCategoryMeta(): void
    {
        $mainSlugs = SeoContent::mainCategorySlugs();

        $translations = DB::table('category_translations')
            ->join('categories', 'categories.id', '=', 'category_translations.category_id')
            ->where('categories.status', 1)
            ->whereIn('category_translations.locale', SeoContent::LOCALES)
            ->get([
                'category_translations.id',
                'category_translations.locale',
                'category_translations.name',
                'category_translations.slug',
                'category_translations.description',
            ]);

        $count = 0;

        foreach ($translations as $translation) {
            $meta = SeoContent::categoryMeta($translation->locale, $translation->name);

            $data = [
                'meta_title' => $meta['meta_title'],
                'meta_description' => $meta['meta_description'],
                'meta_keywords' => $meta['meta_keywords'],
            ];

            if (in_array($translation->slug, $mainSlugs, true)) {
                $data['description'] = SeoContent::categoryIntro($translation->locale, $translation->name);
            }

            DB::table('category_translations')->where('id', $translation->id)->update($data);
            $count++;
        }

        $this->line("category meta: {$count} translation(s)");
    }

    protected function applyPages(int $channelId): void
    {
        $whatsapp = $this->whatsappButton();

        foreach (SeoContent::pages() as $slug => $locales) {
            $pageId = DB::table('cms_page_translations')
                ->where('url_key', $slug)
                ->value('cms_page_id');

            if (! $pageId) {
                $pageId = DB::table('cms_pages')->insertGetId([
                    'layout' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('cms_page_channels')->updateOrInsert(
                ['cms_page_id' => $pageId, 'channel_id' => $channelId],
                []
            );

            foreach ($locales as $locale => $page) {
                DB::table('cms_page_translations')->updateOrInsert(
                    ['cms_page_id' => $pageId, 'locale' => $locale],
                    [
                        'page_title' => $page['page_title'],
                        'url_key' => $slug,
                        'html_content' => str_replace('{whatsapp}', $whatsapp[$locale] ?? '', $page['html_content']),
                        'meta_title' => $page['meta_title'],
                        'meta_description' => $page['meta_description'],
                        'meta_keywords' => $page['meta_keywords'],
                    ]
                );
            }

            DB::table('cms_pages')->where('id', $pageId)->update(['updated_at' => now()]);

            $this->line("cms page /page/{$slug}: id {$pageId}");
        }
    }

    /**
     * WhatsApp CTA per locale, built from the admin-configured number
     * (Configuration → General → WhatsApp). Empty when unset.
     */
    protected function whatsappButton(): array
    {
        $phone = preg_replace('/\D+/', '', (string) core()->getConfigData('general.general.whatsapp.phone-number'));

        if (! $phone) {
            return [];
        }

        $labels = [
            'ar' => 'تواصل معنا عبر واتساب',
            'fr' => 'Contactez-nous sur WhatsApp',
            'en' => 'Contact us on WhatsApp',
        ];

        $messages = [
            'ar' => 'السلام، بغيت معلومات على جملة أونلاين',
            'fr' => 'Bonjour, je veux des informations sur Jemla En Ligne',
            'en' => 'Hello, I would like information about Jemla En Ligne',
        ];

        $buttons = [];

        foreach ($labels as $locale => $label) {
            $url = 'https://wa.me/'.$phone.'?text='.rawurlencode($messages[$locale]);
            $buttons[$locale] = '<a href="'.$url.'" target="_blank" rel="noopener"><strong>'.$label.'</strong></a>';
        }

        return $buttons;
    }
}
