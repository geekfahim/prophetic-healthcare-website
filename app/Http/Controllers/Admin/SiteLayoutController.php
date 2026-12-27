<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PageController;
use App\Models\CmsPage;
use App\Models\MediaAsset;
use App\Models\WebsiteSetting;
use App\Services\CmsContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiteLayoutController extends Controller
{
    public function edit(): View
    {
        $ready = Schema::hasTable('website_settings');
        $content = WebsiteSetting::current()['layout'];
        $used = collect($content['appearance'] ?? [])->pluck('background_image')->push($content['logo'] ?? null)->filter();
        $assets = $ready && Schema::hasTable('media_assets')
            ? MediaAsset::images()->where(fn ($query) => $query->whereNull('archived_at')->orWhereIn('id', $used))
                ->orderBy('label')->get(['id', 'label'])
            : collect();

        return view('admin.site-layout.edit', compact('ready', 'content', 'assets'));
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('website_settings'), 503, __('settings.pending'));
        WebsiteSetting::updateOrCreate(['section' => 'layout'], ['content' => $this->settings($request)]);

        return to_route('admin.layout.edit')->with('status', __('settings.saved'));
    }

    public function preview(Request $request, string $language, PageController $pages): View
    {
        $page = CmsPage::forPublicPage('home', true) ?? new CmsPage(['key' => 'home', 'built_in' => true]);
        $page->draft = $page->published ?? [];

        return $pages->preview($page, $language, $this->settings($request));
    }

    private function settings(Request $request): array
    {
        $labels = array_keys(config('site-layout.labels'));
        $menus = config('site-layout.menus');
        $rules = [
            'logo' => ['nullable', 'uuid', MediaAsset::imageExists()],
            'labels' => ['required', 'array:'.implode(',', $labels)],
            'labels.*' => ['array:bn,en'],
            'labels.*.*' => ['nullable', 'string', 'max:120'],
            'menus' => ['required', 'array:'.implode(',', array_keys($menus))],
            'appearance' => ['nullable', 'array:topbar,header,footer'],
            'appearance.*' => ['array:background,text,accent,background_image'],
            'appearance.*.background_image' => ['nullable', 'uuid', MediaAsset::imageExists()],
        ];
        foreach (['background', 'text', 'accent'] as $color) {
            $rules['appearance.*.'.$color] = ['nullable', 'string', CmsContent::COLOR_RULE];
        }

        foreach ($menus as $group => $items) {
            $field = 'menus.'.$group;
            $rules[$field] = ['required', 'array', 'size:'.count($items)];
            $rules[$field.'.*'] = ['array:key,hidden,labels'];
            $rules[$field.'.*.key'] = ['required', 'distinct', Rule::in(array_keys($items))];
            $rules[$field.'.*.hidden'] = ['required', 'boolean'];
            $rules[$field.'.*.labels'] = ['array:bn,en'];
            $rules[$field.'.*.labels.*'] = ['nullable', 'string', 'max:80'];
        }

        return $request->validate($rules);
    }
}
