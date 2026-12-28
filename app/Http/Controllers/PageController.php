<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\CmsPage;
use App\Models\MediaAsset;
use App\Models\PageSeo;
use App\Models\Supplement;
use App\Models\Survey;
use App\Models\WebsiteSetting;
use App\Services\CmsContent;
use App\Services\RuqyahPlaylist;
use App\Services\SurveyDefinition;
use App\Services\WelcomeAudio;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class PageController extends Controller
{
    public function redirect(Request $request, string $page = 'home'): RedirectResponse
    {
        $locales = config('prophetic.locales');
        $locale = $request->cookie('locale');
        if (! in_array($locale, $locales, true)) {
            $locale = config('prophetic.default_locale');
        }

        return redirect()->route($page, ['locale' => $locale] + $request->query());
    }

    public function show(Request $request, string $locale): View
    {
        $criteria = ['page' => $request->route()->getName(), 'locale' => $locale];

        return $this->render(PageSeo::publicRecord($criteria) ?? new PageSeo($criteria));
    }

    public function alias(Request $request, string $locale, string $slug): RedirectResponse
    {
        $seo = PageSeo::publicRecord(compact('locale', 'slug'));
        if (! $seo || ! array_key_exists($seo->page, config('prophetic.pages'))) {
            return app(SearchController::class)->legacy($request);
        }

        return redirect()->route($seo->page, ['locale' => $locale] + $request->query(), 301);
    }

    public function showBlogPost(string $locale, string $slug): View
    {
        return $this->blogArticle(BlogPost::live()->where('slug', $slug)->firstOrFail(), $locale);
    }

    public function blogArticle(BlogPost $post, string $locale, bool $preview = false): View
    {
        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);
        $article = $preview ? $post->draft : $post->published;
        $title = BlogPost::text($article, 'title', $locale);
        $brand = WebsiteSetting::current()['general']['name_'.$locale];
        $seo = new PageSeo([
            'page' => 'blog', 'locale' => $locale,
            'title' => BlogPost::text($article, 'seo_title', $locale) ?: $title.' — '.$brand,
            'description' => BlogPost::text($article, 'seo_description', $locale) ?: BlogPost::text($article, 'excerpt', $locale),
            'indexable' => $article['indexable'] ?? true,
            'og_title' => $article['og_title'][$locale] ?? null,
            'og_description' => $article['og_description'][$locale] ?? null,
            'twitter_title' => $article['twitter_title'][$locale] ?? null,
            'twitter_description' => $article['twitter_description'][$locale] ?? null,
        ]);

        return $this->render($seo, snapshot: [], preview: $preview, blogPost: $post);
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

    private function render(PageSeo $seo, ?array $snapshot = null, ?string $slug = null, bool $preview = false, ?array $layout = null, ?array $survey = null, ?BlogPost $blogPost = null): View
    {
        $page = $seo->page;
        $locale = $seo->locale;
        $settings = WebsiteSetting::current();
        $phone = $settings['contact']['phone'];

        $snapshot ??= CmsPage::forPublicPage($page, true)?->published ?? [];
        $branchSnapshot = $page === 'branches' ? $snapshot : (CmsPage::forPublicPage('branches', true)?->published ?? []);
        $branches = config('prophetic.branches');
        foreach ($branches as $key => &$branch) {
            foreach (['name', 'address', 'hours'] as $field) {
                if (isset($branch[$field])) {
                    $branch[$field][$locale] = CmsContent::copy($branchSnapshot, $locale, "prophetic.branches.$key.$field");
                }
            }
        }
        unset($branch);
        $pageUrl = fn (string $language, array $query = []) => route(
            $blogPost ? 'blog.post' : $page,
            ['locale' => $language] + ($blogPost ? ['slug' => $blogPost->slug] : ($slug === null ? [] : ['slug' => $slug])) + $query
        );
        $imageIds = collect($snapshot['sections'] ?? [])->pluck('image')
            ->push($snapshot['hero_image'] ?? null)
            ->merge(collect($snapshot['regions'] ?? [])->pluck('images')->flatten())
            ->filter()->unique();
        $media = $imageIds->isEmpty() ? collect() : MediaAsset::whereIn('id', $imageIds)->get()->keyBy('id');
        $hero = $media->get($snapshot['hero_image'] ?? '');

        $article = $blogPost ? ($preview ? $blogPost->draft : $blogPost->published) : null;

        $posts = ! $blogPost && in_array($page, ['home', 'blog'], true) ? $this->blogPosts($page) : null;
        $pagination = $posts instanceof LengthAwarePaginator && $posts->currentPage() > 1 ? ['page' => $posts->currentPage()] : [];
        $indexable = ! $preview && ($slug === null ? ($seo->indexable ?? true) : (bool) ($snapshot['search_indexable'] ?? false))
            && (! $pagination || $posts->currentPage() <= $posts->lastPage());
        $alternates = [];
        if ($indexable) {
            foreach (config('prophetic.locales') as $language) {
                if ($blogPost || $slug !== null || $language === $locale || (PageSeo::publicRecord(['page' => $page, 'locale' => $language])?->indexable ?? true)) {
                    $alternates[$language] = $pageUrl($language, $pagination);
                }
            }
        }

        return view($blogPost ? 'pages.blog-post' : ($slug === null ? 'pages.'.$page : 'pages.cms-page'), [
            'pageUrl' => $pageUrl,
            'canonical' => $pageUrl($locale, $pagination),
            'alternates' => $alternates,
            'indexable' => $indexable,
            'searchSettings' => $settings['seo'],
            'copy' => fn (string $key, array $replace = []) => CmsContent::copy($snapshot, $locale, $key, $replace),
            'cmsSnapshot' => $snapshot,
            'cmsPreview' => $preview,
            'welcomeAudio' => WelcomeAudio::forPage($settings['welcome_audio'], $page, $preview),
            'cmsMedia' => $media,
            'cmsImage' => function (string $region, string $slot, string $default) use ($snapshot, $media, $locale): array {
                $image = $media->get($snapshot['regions'][$region]['images'][$slot] ?? '');

                return [
                    'url' => $image ? route('media.image', $image->id) : asset($default),
                    'alt' => $image?->{'alt_'.$locale} ?? $image?->alt_bn ?? '',
                ];
            },
            'cmsHeroAlt' => $hero ? ($hero->{'alt_'.$locale} ?? $hero->alt_bn ?? '') : null,
            'customTitle' => $slug !== null
                ? (CmsContent::localized($snapshot['title'] ?? [], $locale) ?: $slug)
                : '',
            'page' => $page,
            'seo' => $seo,
            'locale' => $locale,
            'brand' => $settings['general']['name_'.$locale],
            'surveyCategories' => $page === 'survey'
                ? ($survey ?? $this->surveyTopics($locale, $preview))
                : [],
            'siteLayout' => $layout ?? $settings['layout'],
            'blogPosts' => $posts,
            'blogDefaultImage' => $settings['blog']['image_id'],
            'blogPost' => $blogPost,
            'article' => $article,
            'articleImage' => $article ? BlogPost::image($article, $settings['blog']['image_id'], $locale, verifyFile: true) : null,
            'supplements' => $page === 'supplements' ? Supplement::catalog($snapshot) : null,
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
            'branches' => $branches,
            'phone' => $phone,
            'displayPhone' => $locale === 'bn'
                ? strtr($phone, array_combine(range(0, 9), mb_str_split('০১২৩৪৫৬৭৮৯')))
                : $phone,
            'whatsapp' => 'https://wa.me/'.ltrim($settings['contact']['whatsapp'] ?: '88'.$phone, '+'),
        ]);
    }

    private function blogPosts(string $page): Collection|LengthAwarePaginator|null
    {
        try {
            $query = BlogPost::live()->latest('published_at')->latest('id');

            return $page === 'home'
                ? $query->limit(3)->get()
                : $query->paginate(9);
        } catch (QueryException $exception) {
            if (! in_array($exception->errorInfo[1] ?? null, [1044, 1045, 1049, 1146, 2002, 2003, 2006], true)
                && ! str_contains($exception->getMessage(), 'no such table: blog_posts')) {
                throw $exception;
            }

            return null;
        }
    }

    private function surveyTopics(string $locale, bool $preview): array
    {
        if (! Schema::hasTable('surveys')) {
            return [];
        }

        return Survey::where('enabled', true)->whereNotNull('current_publication_id')
            ->with('currentPublication')->orderBy('position')->orderBy('id')->get()
            ->map(function (Survey $survey) use ($locale, $preview) {
                if ($preview) {
                    return SurveyDefinition::forLocale($survey->draft, $locale) + [
                        'start' => null, 'revision' => $survey->revision,
                        'submit' => route('admin.survey.preview-score', ['survey' => $survey, 'language' => $locale]),
                    ];
                }

                return SurveyDefinition::forLocale($survey->currentPublication->definition, $locale) + [
                    'publication' => $survey->current_publication_id,
                    'start' => route('survey.start', ['survey' => $survey]),
                    'submit' => route('survey.submit', ['survey' => $survey]),
                ];
            })->all();
    }
}
