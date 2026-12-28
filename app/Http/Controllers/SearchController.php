<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\CmsPage;
use App\Models\PageSeo;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use XMLWriter;

class SearchController extends Controller
{
    public function sitemap()
    {
        $locales = config('prophetic.locales');
        $records = Schema::hasTable('page_seos')
            ? PageSeo::get(['page', 'locale', 'indexable'])->groupBy('page')->map->keyBy('locale')
            : collect();

        return response()->stream(function () use ($locales, $records) {
            $xml = new XMLWriter;
            $xml->openUri('php://output');
            $xml->startDocument('1.0', 'UTF-8');
            $xml->startElement('urlset');
            $xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
            $xml->writeAttribute('xmlns:xhtml', 'http://www.w3.org/1999/xhtml');
            foreach (array_keys(config('prophetic.pages')) as $page) {
                $urls = [];
                foreach ($locales as $locale) {
                    if ($records[$page][$locale]->indexable ?? true) {
                        $urls[$locale] = route($page, ['locale' => $locale]);
                    }
                }
                $this->entries($xml, $urls);
            }

            if (Schema::hasTable('blog_posts')) {
                foreach (BlogPost::live()->lazyById(200) as $post) {
                    if ($post->published['indexable'] ?? true) {
                        $urls = [];
                        foreach ($locales as $locale) {
                            $urls[$locale] = route('blog.post', ['locale' => $locale, 'slug' => $post->slug]);
                        }
                        $this->entries($xml, $urls);
                    }
                }
            }
            if (Schema::hasTable('cms_pages')) {
                foreach (CmsPage::where('built_in', false)->whereNotNull('published')->lazyById(200) as $page) {
                    if ($page->published['search_indexable'] ?? false) {
                        $urls = [];
                        foreach ($locales as $locale) {
                            $urls[$locale] = route('cms.page', ['locale' => $locale, 'slug' => $page->key]);
                        }
                        $this->entries($xml, $urls);
                    }
                }
            }
            $xml->endElement();
            $xml->endDocument();
            $xml->flush();
        }, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $rules = "User-agent: *\nDisallow: /admin\nSitemap: ".route('search.sitemap')."\n";

        return response($rules, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function legacy(Request $request)
    {
        $path = '/'.trim($request->decodedPath(), '/');
        $target = WebsiteSetting::current()['seo']['redirects'][$path] ?? null;
        abort_unless($target, 404);

        return redirect()->route($target['page'], ['locale' => $target['locale']] + $request->query(), 301);
    }

    private function entries(XMLWriter $xml, array $urls): void
    {
        foreach ($urls as $url) {
            $xml->startElement('url');
            $xml->writeElement('loc', $url);
            if (count($urls) > 1) {
                foreach ($urls + ['x-default' => $urls[config('prophetic.default_locale')] ?? reset($urls)] as $lang => $href) {
                    $xml->startElement('xhtml:link');
                    $xml->writeAttribute('rel', 'alternate');
                    $xml->writeAttribute('hreflang', $lang);
                    $xml->writeAttribute('href', $href);
                    $xml->endElement();
                }
            }
            $xml->endElement();
        }
    }
}
