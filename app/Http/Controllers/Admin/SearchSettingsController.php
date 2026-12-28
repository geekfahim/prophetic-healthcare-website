<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use App\Models\WebsiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SearchSettingsController extends Controller
{
    public function edit(): View
    {
        $settings = WebsiteSetting::current()['seo'];
        $assets = MediaAsset::images()->where(fn ($query) => $query->whereNull('archived_at')->orWhere('id', $settings['image_id']))
            ->orderBy('label')->get(['id', 'label']);
        $redirects = collect($settings['redirects'])->map(fn ($target, $source) => "$source = ".$target['locale'].':'.$target['page'])->implode("\n");

        return view('admin.seo.settings', compact('settings', 'assets', 'redirects'));
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = $request->validate([
            'verification' => ['nullable', 'string', 'max:150', 'regex:/\A[A-Za-z0-9_-]+\z/'],
            'measurement_id' => ['nullable', 'string', 'regex:/\AG-[A-Z0-9]{4,20}\z/'],
            'image_id' => ['nullable', 'uuid', MediaAsset::imageExists()],
            'redirects' => ['nullable', 'string', 'max:12000'],
        ]);
        $locales = config('prophetic.locales');
        $pages = config('prophetic.pages');
        $redirects = [];
        foreach (preg_split('/\R/u', $settings['redirects'] ?? '', -1, PREG_SPLIT_NO_EMPTY) as $line) {
            if (trim($line) === '') {
                continue;
            }
            if (! preg_match('~\A\s*(/[\p{L}\p{M}\p{N}_/-]+)\s*=\s*([a-z]{2}):([a-z0-9-]+)\s*\z~u', $line, $parts)) {
                throw ValidationException::withMessages(['redirects' => __('seo.redirect_invalid', ['line' => $line])]);
            }
            [, $source, $locale, $page] = $parts;
            $source = rtrim($source, '/');
            if ($source === '' || ! in_array($locale, $locales, true) || ! array_key_exists($page, $pages)
                || str_contains($source, '//') || preg_match('~\A/admin(?:/|$)~i', $source)
                || isset($redirects[$source])) {
                throw ValidationException::withMessages(['redirects' => __('seo.redirect_invalid', ['line' => $line])]);
            }

            $redirects[$source] = compact('page', 'locale');
        }

        $settings['redirects'] = $redirects;
        WebsiteSetting::updateOrCreate(['section' => 'seo'], ['content' => $settings]);

        return to_route('admin.search.edit')->with('status', __('seo.saved'));
    }
}
