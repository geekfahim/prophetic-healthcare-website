<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PageController;
use App\Models\CmsPage;
use App\Models\MediaAsset;
use App\Services\CmsContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CmsPageController extends Controller
{
    public function index(): View
    {
        $ready = Schema::hasTable('cms_pages');
        $builtIns = config('prophetic.pages');
        $custom = $ready ? CmsPage::where('built_in', false)->latest()->paginate(20) : null;

        return view('admin.cms.index', compact('ready', 'builtIns', 'custom'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('cms_pages'), 503, __('cms.pending'));

        $data = $request->validate([
            'key' => ['required', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', 'unique:cms_pages,key', Rule::notIn(array_keys(config('prophetic.pages')))],
            'title' => ['required', 'string', 'max:160'],
        ]);
        $page = CmsPage::create([
            'key' => $data['key'],
            'built_in' => false,
            'draft' => ['title' => ['bn' => $data['title']], 'search_indexable' => true],
        ]);

        return to_route('admin.cms.edit', $page->key);
    }

    public function edit(string $key): View
    {
        $page = $this->page($key);
        $fields = $page->built_in ? CmsContent::fields($key) : [];
        $regions = CmsContent::regions($key);
        $assets = MediaAsset::images()->whereNull('archived_at')->orderBy('label')->get(['id', 'label']);
        $archived = collect($page->draft['sections'] ?? [])->pluck('image')
            ->push($page->draft['hero_image'] ?? null)
            ->merge(collect($page->draft['regions'] ?? [])->pluck('background_image'))
            ->merge(collect($page->draft['regions'] ?? [])->pluck('images')->flatten())
            ->filter()->diff($assets->modelKeys());
        $assets = $assets->merge(MediaAsset::images()->whereIn('id', $archived)->get(['id', 'label']));

        return view('admin.cms.edit', compact('page', 'fields', 'assets', 'regions'));
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $page = $this->page($key);
        if ($request->input('action') === 'unpublish') {
            $data = $request->validate(['revision' => ['required', 'integer', 'min:0']]);
            $updated = CmsPage::whereKey($page->id)->where('revision', $data['revision'])
                ->whereNotNull('published')->update(['published' => null, 'revision' => DB::raw('revision + 1')]);
            abort_unless($updated === 1, 409, __('cms.conflict'));

            return to_route('admin.cms.edit', $key)->with('status', __('cms.unpublish_done'));
        }

        $data = $request->validate([
            'revision' => ['required', 'integer', 'min:0'],
            'action' => ['required', Rule::in(['draft', 'publish'])],
        ]);
        $draft = $this->snapshot($request, $page);

        DB::transaction(function () use ($page, $data, $draft) {
            CmsPage::firstOrCreate(['key' => $page->key], ['built_in' => $page->built_in, 'draft' => []]);
            $record = CmsPage::where('key', $page->key)->lockForUpdate()->firstOrFail();
            abort_if($record->revision !== (int) $data['revision'], 409, __('cms.conflict'));
            $record->draft = $draft;
            $record->revision++;
            if ($data['action'] === 'publish') {
                $record->published = $draft;
            }
            $record->save();
        });

        return to_route('admin.cms.edit', $key)->with('status', __('cms.'.$data['action'].'_done'));
    }

    public function preview(string $key, string $language, PageController $pages): View
    {
        return $pages->preview($this->page($key), $language);
    }

    public function livePreview(Request $request, string $key, string $language, PageController $pages): View
    {
        $page = $this->page($key);
        $page->draft = $this->snapshot($request, $page, preview: true);

        return $pages->preview($page, $language);
    }

    private function snapshot(Request $request, CmsPage $page, bool $preview = false): array
    {
        $rules = [
            'title' => ['nullable', 'array:bn,en'],
            'title.bn' => [Rule::requiredIf(! $preview && ! $page->built_in), 'nullable', 'string', 'max:160'],
            'title.en' => ['nullable', 'string', 'max:160'],
            'search_indexable' => ['nullable', 'boolean'],
            'search_description' => ['nullable', 'array:bn,en'],
            'search_description.*' => ['nullable', 'string', 'max:500'],
            'hero_image' => ['nullable', 'uuid', MediaAsset::imageExists()],
            'copy' => ['nullable', 'array:bn,en'],
            'copy.*' => ['array'],
            'copy.*.*' => ['nullable', 'string', 'max:4000'],
            'home_sections' => ['nullable', 'array', 'max:11'],
            'home_sections.*' => ['array:key,hidden'],
            'home_sections.*.key' => ['required', 'distinct', Rule::in(array_keys(config('cms.home_sections')))],
            'home_sections.*.hidden' => ['required', 'boolean'],
            'sections' => ['nullable', 'array', 'max:30'],
            'sections.*' => ['array:type,background,layout,hidden,title,body,image,label,url,items,appearance'],
            'sections.*.appearance' => ['nullable', 'array:background,text,accent'],
            'sections.*.appearance.*' => ['nullable', 'string', CmsContent::COLOR_RULE],
            'sections.*.type' => ['required', Rule::in(array_keys(config('cms.sections')))],
            'sections.*.background' => ['required', Rule::in(config('cms.backgrounds'))],
            'sections.*.layout' => ['required', Rule::in(config('cms.layouts'))],
            'sections.*.hidden' => ['required', 'boolean'],
            'sections.*.title' => ['nullable', 'array:bn,en'],
            'sections.*.title.bn' => [$preview ? 'nullable' : 'required', 'string', 'max:160'],
            'sections.*.title.en' => ['nullable', 'string', 'max:160'],
            'sections.*.body' => ['nullable', 'array:bn,en'],
            'sections.*.body.*' => ['nullable', 'string', 'max:4000'],
            'sections.*.items' => ['nullable', 'array:bn,en'],
            'sections.*.items.*' => ['nullable', 'string', 'max:2000'],
            'sections.*.image' => ['nullable', 'uuid', MediaAsset::imageExists()],
            'sections.*.label' => ['nullable', 'array:bn,en'],
            'sections.*.label.*' => ['nullable', 'string', 'max:100'],
            'sections.*.url' => ['nullable', 'url:http,https', 'max:500'],
        ];
        $regions = CmsContent::regions($page->key);
        $rules['regions'] = ['nullable', 'array:'.implode(',', array_keys($regions))];
        foreach ($regions as $region => $definition) {
            $prefix = 'regions.'.$region;
            $rules[$prefix] = ['array:background,text,accent,background_image,images'];
            foreach (['background', 'text', 'accent'] as $color) {
                $rules[$prefix.'.'.$color] = ['nullable', 'string', CmsContent::COLOR_RULE];
            }
            $rules[$prefix.'.background_image'] = ['nullable', 'uuid', MediaAsset::imageExists()];
            if (! empty($definition['images'])) {
                $rules[$prefix.'.images'] = ['array:'.implode(',', array_keys($definition['images']))];
                $rules[$prefix.'.images.*'] = ['nullable', 'uuid', MediaAsset::imageExists()];
            } else {
                $rules[$prefix.'.images'] = ['missing'];
            }
        }
        $data = $request->validate($rules);
        $draft = [
            'title' => $data['title'] ?? [],
            'hero_image' => $data['hero_image'] ?? null,
            'sections' => array_values($data['sections'] ?? []),
            'regions' => $data['regions'] ?? [],
            'copy' => $page->draft['copy'] ?? [],
        ];
        if ($page->key === 'home') {
            $draft['home_sections'] = array_values($data['home_sections'] ?? []);
        }
        if (! $page->built_in) {
            $draft['search_indexable'] = (bool) ($data['search_indexable'] ?? false);
            $draft['search_description'] = $data['search_description'] ?? [];
        }
        foreach (config('prophetic.locales') as $locale) {
            foreach (CmsContent::fields($page->key) as $index => $field) {
                if (array_key_exists($index, $data['copy'][$locale] ?? [])) {
                    $value = $data['copy'][$locale][$index];
                    if ($value === null) {
                        unset($draft['copy'][$locale][$field]);
                    } else {
                        $draft['copy'][$locale][$field] = $value;
                    }
                }
            }
        }

        return $draft;
    }

    private function page(string $key): CmsPage
    {
        abort_unless(Schema::hasTable('cms_pages'), 503, __('cms.pending'));

        return CmsPage::where('key', $key)->first()
            ?? (array_key_exists($key, config('prophetic.pages'))
                ? new CmsPage(['key' => $key, 'built_in' => true, 'draft' => []])
                : abort(404));
    }
}
