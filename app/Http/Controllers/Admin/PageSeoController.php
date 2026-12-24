<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageSeoRequest;
use App\Models\PageSeo;
use App\Services\SeoImage;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PageSeoController extends Controller
{
    public function index(): View
    {
        return view('admin.seo.index', [
            'pages' => config('prophetic.pages'),
            'records' => PageSeo::all()->groupBy('page')->map->keyBy('locale'),
        ]);
    }

    public function edit(string $page, string $language): View
    {
        return view('admin.seo.edit', [
            'seo' => PageSeo::firstOrNew(['page' => $page, 'locale' => $language], ['indexable' => true]),
        ]);
    }

    public function update(PageSeoRequest $request, string $page, string $language): RedirectResponse
    {
        $newId = $request->hasFile('image') ? SeoImage::store($request->file('image')) : null;
        try {
            $oldId = DB::transaction(function () use ($page, $language, $request, $newId) {
                $seo = PageSeo::lockForUpdate()->firstOrNew(['page' => $page, 'locale' => $language]);
                $oldId = $seo->image_id;
                $seo->fill($request->safe()->except(['image', 'remove_image', 'image_alt']));
                $seo->image_id = $request->boolean('remove_image') ? null : ($newId ?? $oldId);
                $seo->image_alt = $seo->image_id ? $request->validated('image_alt', $seo->image_alt) : null;
                if ($seo->image_id && blank($seo->image_alt)) {
                    throw ValidationException::withMessages(['image_alt' => __('seo.alt_required')]);
                }
                $seo->save();

                return $oldId !== $seo->image_id ? $oldId : null;
            });
        } catch (Throwable $exception) {
            SeoImage::remove($newId);
            if ($exception instanceof UniqueConstraintViolationException) {
                return back()->withInput()->withErrors(['slug' => __('seo.bad_slug')]);
            }
            throw $exception;
        }
        SeoImage::remove($oldId);

        return to_route('admin.seo.edit', [$page, $language])->with('success', __('seo.saved'));
    }
}
