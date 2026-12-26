<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use App\Models\Supplement;
use App\Services\RasterImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class SupplementController extends Controller
{
    public function index(): View
    {
        $products = Schema::hasTable('supplements') ? Supplement::orderBy('id')->paginate(20) : null;

        return view('admin.supplements.index', compact('products'));
    }

    public function create(): View
    {
        abort_unless(Schema::hasTable('supplements'), 503);

        return view('admin.supplements.form', ['product' => new Supplement]);
    }

    public function edit(Supplement $supplement): View
    {
        return view('admin.supplements.form', ['product' => $supplement]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('supplements'), 503);

        return $this->save($request, new Supplement);
    }

    public function update(Request $request, Supplement $supplement): RedirectResponse
    {
        return $this->save($request, $supplement);
    }

    private function save(Request $request, Supplement $product): RedirectResponse
    {
        $data = $request->validate([
            'name_bn' => ['required', 'string', 'max:160'],
            'name_en' => ['required', 'string', 'max:160'],
            'size_bn' => ['nullable', 'string', 'max:120'],
            'size_en' => ['nullable', 'string', 'max:120'],
            'description_bn' => ['nullable', 'string', 'max:1000'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'integer', 'min:0', 'max:9999999'],
            'image' => [$product->imageUrl() ? 'nullable' : 'required', 'file', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'dimensions:max_width=4096,max_height=4096'],
        ]);

        $file = $data['image'] ?? null;
        unset($data['image']);
        if (! $product->exists) {
            $slug = Str::limit(Str::slug($data['name_en']), 125, '') ?: 'supplement';
            $data['slug'] = $slug.'-'.Str::lower(Str::random(10));
        }

        $path = null;
        if ($file) {
            $bytes = RasterImage::jpeg($file);
            if ($bytes === null) {
                throw ValidationException::withMessages(['image' => __('media.invalid')]);
            }
            $data['image_id'] = (string) Str::uuid();
            $path = MediaAsset::path($data['image_id']);
            if (! Storage::disk('local')->put($path, $bytes)) {
                throw ValidationException::withMessages(['image' => __('media.write_failed')]);
            }
        }

        try {
            DB::transaction(function () use ($path, $product, $data) {
                if ($path) {
                    MediaAsset::create(['id' => $data['image_id'], 'label' => $data['name_bn']]);
                }
                $product->fill($data)->save();
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        }

        return to_route('admin.supplements.edit', $product)->with('status', __('supplement_admin.saved'));
    }
}
