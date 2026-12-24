<?php

namespace App\Http\Controllers;

use App\Models\CmsPage;
use App\Models\MediaAsset;
use App\Models\PageSeo;
use App\Models\WebsiteSetting;
use App\Services\CmsContent;
use App\Services\RuqyahPlaylist;
use App\Services\SurveyDefinition;
use App\Services\WelcomeAudio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class PageController extends Controller
{
    public function redirect(Request $request, string $page = 'home'): RedirectResponse
    {
        $locales = config('prophetic.locales');
        $locale = $request->cookie('locale');
        if (! in_array($locale, $locales, true)) {
            $locale = $request->getPreferredLanguage($locales);
        }

        return redirect()->route($page, ['locale' => $locale] + $request->query());
    }

    public function show(Request $request, string $locale): View
    {
        $criteria = ['page' => $request->route()->getName(), 'locale' => $locale];

        return $this->render(PageSeo::publicRecord($criteria) ?? new PageSeo($criteria));
    }

    public function alias(string $locale, string $slug): View
    {
        $seo = PageSeo::publicRecord(compact('locale', 'slug'));
        abort_unless($seo && array_key_exists($seo->page, config('prophetic.pages')), 404);

        return $this->render($seo);
    }

    public function custom(string $locale, string $slug): View
    {
        $page = CmsPage::forPublicPage($slug, false);
        abort_unless($page, 404);

        return $this->render(new PageSeo(['page' => 'cms.page', 'locale' => $locale]), $page->published, $slug);
    }

    public function ruqyahAudioTitles(Request $request, RuqyahPlaylist $playlists): JsonResponse
    {
        abort_unless(WebsiteSetting::current()['ruqyah_audio']['playlist'], 404);
        $data = $request->validate([
            'videos' => ['required', 'array', 'list', 'max:18'],
            'videos.*' => ['required', 'string', 'distinct', 'regex:/\A[A-Za-z0-9_-]{11}\z/'],
        ]);

        return response()->json((object) $playlists->videoTitles($data['videos']));
    }

    public function preview(CmsPage $page, string $locale, ?array $layout = null, ?array $survey = null): View
    {
        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);
        $seo = $page->built_in
            ? (PageSeo::publicRecord(['page' => $page->key, 'locale' => $locale]) ?? new PageSeo(['page' => $page->key, 'locale' => $locale]))
            : new PageSeo(['page' => 'cms.page', 'locale' => $locale]);

        return $this->render($seo, $page->draft, $page->built_in ? null : $page->key, true, $layout, $survey);
    }

    private function render(PageSeo $seo, ?array $snapshot = null, ?string $slug = null, bool $preview = false, ?array $layout = null, ?array $survey = null): View
    {
        $page = $seo->page;
        $locale = $seo->locale;
        $settings = WebsiteSetting::current();
        $phone = $settings['contact']['phone'];

        $snapshot ??= CmsPage::forPublicPage($page, true)?->published ?? [];
        $pageUrl = fn (string $language, array $query = []) => route(
            $page, ['locale' => $language] + ($slug === null ? [] : ['slug' => $slug]) + $query
        );
        $imageIds = collect($snapshot['sections'] ?? [])->pluck('image')->push($snapshot['hero_image'] ?? null)->filter();
        $media = $imageIds->isEmpty() ? collect() : MediaAsset::whereIn('id', $imageIds)->get()->keyBy('id');
        $hero = $media->get($snapshot['hero_image'] ?? '');

        return view($slug === null ? 'pages.'.$page : 'pages.cms-page', [
            'pageUrl' => $pageUrl,
            'copy' => fn (string $key, array $replace = []) => CmsContent::copy($snapshot, $locale, $key, $replace),
            'cmsSnapshot' => $snapshot,
            'cmsPreview' => $preview,
            'welcomeAudio' => WelcomeAudio::forPage($settings['welcome_audio'], $page, $preview),
            'cmsMedia' => $media,
            'cmsHeroAlt' => $hero ? ($hero->{'alt_'.$locale} ?? $hero->alt_bn ?? '') : null,
            'customTitle' => $slug !== null
                ? (CmsContent::localized($snapshot['title'] ?? [], $locale) ?: $slug)
                : '',
            'page' => $page,
            'seo' => $seo,
            'locale' => $locale,
            'brand' => $settings['general']['name_'.$locale],
            'surveyCategories' => $page === 'survey'
                ? SurveyDefinition::forLocale($survey ?? $settings['survey']['published'] ?? SurveyDefinition::defaults(), $locale)
                : [],
            'siteLayout' => $layout ?? $settings['layout'],
            'ruqyahAudio' => $page === 'ruqyah-audio' ? app(RuqyahPlaylist::class)->catalog($settings['ruqyah_audio']) : null,
            'siteEmail' => $settings['contact']['email'],
            'social' => $settings['social'],
            'services' => [
                'ruqyah' => route('ruqyah'),
                'survey' => route('survey'),
                'hijama' => route('hijama'),
                'dry' => route('hijama').'#dry-cupping',
                'fire' => route('hijama').'#fire-cupping',
                'massage_cupping' => route('massage').'#massage-cupping',
                'acupressure' => route('massage').'#acupressure',
                'acupuncture' => route('acupuncture'),
                'massage' => route('massage'),
                'supplements' => route('supplements'),
            ],
            'branches' => config('prophetic.branches'),
            'phone' => $phone,
            'displayPhone' => $locale === 'bn'
                ? strtr($phone, array_combine(range(0, 9), mb_str_split('০১২৩৪৫৬৭৮৯')))
                : $phone,
            'whatsapp' => 'https://wa.me/'.ltrim($settings['contact']['whatsapp'] ?: '88'.$phone, '+'),
        ]);
    }
}
