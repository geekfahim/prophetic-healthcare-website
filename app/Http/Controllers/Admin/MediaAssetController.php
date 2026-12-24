<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use App\Services\RasterImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class MediaAssetController extends Controller
{
    public function index(Request $request): View
    {
        $archived = $request->boolean('archived');
        $audioAvailable = MediaAsset::audioReady();
        $audio = $audioAvailable && $request->query('kind') === 'audio';
        $assets = Schema::hasTable('media_assets')
            ? ($audio ? MediaAsset::whereNotNull('audio_mime') : MediaAsset::images())
                ->when($archived, fn ($query) => $query->whereNotNull('archived_at'), fn ($query) => $query->whereNull('archived_at'))
                ->latest()->orderBy('id')->paginate(18)->withQueryString()
            : null;

        return view('admin.media.index', compact('assets', 'archived', 'audio', 'audioAvailable'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('media_assets'), 503, __('media.pending'));

        $data = $request->validate($this->metadataRules() + [
            'image' => ['required', 'file', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'dimensions:max_width=4096,max_height=4096'],
        ]);
        $bytes = RasterImage::jpeg($data['image']);
        if ($bytes === null) {
            throw ValidationException::withMessages(['image' => __('media.invalid')]);
        }

        $id = (string) Str::uuid();
        $disk = Storage::disk('local');
        $path = MediaAsset::path($id);
        unset($data['image']);

        if (! $disk->put($path, $bytes)) {
            throw ValidationException::withMessages(['image' => __('media.write_failed')]);
        }
        try {
            MediaAsset::create(['id' => $id] + $data);
        } catch (Throwable $exception) {
            $disk->delete($path);

            throw $exception;
        }

        return to_route('admin.media.index')->with('status', __('media.saved'));
    }

    public function edit(MediaAsset $asset): View
    {
        abort_if($asset->audio_mime, 404);

        return view('admin.media.edit', compact('asset'));
    }

    public function storeAudio(Request $request): RedirectResponse
    {
        abort_unless(MediaAsset::audioReady(), 503);
        $data = $request->validate([
            'label' => ['required', 'string', 'max:160'],
            'audio' => ['required', 'file', 'mimes:mp3,wav', 'extensions:mp3,wav', 'max:20480'],
        ]);
        $mime = match ($data['audio']->getMimeType()) {
            'audio/mpeg', 'audio/mp3', 'audio/x-mpeg' => 'audio/mpeg',
            'audio/wav', 'audio/x-wav', 'audio/wave', 'audio/vnd.wave' => 'audio/wav',
            default => throw ValidationException::withMessages(['audio' => __('welcome-audio.invalid')]),
        };
        $id = (string) Str::uuid();
        $path = 'cms-media/'.MediaAsset::audioFilename($id, $mime);
        if (! Storage::disk('local')->putFileAs('cms-media', $data['audio'], basename($path))) {
            throw ValidationException::withMessages(['audio' => __('media.write_failed')]);
        }

        try {
            MediaAsset::create(['id' => $id, 'label' => $data['label'], 'audio_mime' => $mime]);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);

            throw $exception;
        }

        return to_route('admin.media.index', ['kind' => 'audio'])->with('status', __('media.saved'));
    }

    public function update(Request $request, MediaAsset $asset): RedirectResponse
    {
        abort_if($asset->audio_mime, 404);

        $data = $request->validate($this->metadataRules() + ['archived' => ['required', 'boolean']]);
        $data['archived_at'] = $data['archived'] ? ($asset->archived_at ?? now()) : null;
        unset($data['archived']);

        $asset->update($data);

        return to_route('admin.media.index', ['archived' => $asset->archived_at ? 1 : 0])->with('status', __('media.saved'));
    }

    private function metadataRules(): array
    {
        return [
            'label' => ['required', 'string', 'max:160'],
            'alt_bn' => ['present', 'nullable', 'string', 'max:255'],
            'alt_en' => ['present', 'nullable', 'string', 'max:255'],
        ];
    }
}
