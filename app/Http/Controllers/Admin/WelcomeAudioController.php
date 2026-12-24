<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use App\Models\WebsiteSetting;
use App\Services\WelcomeAudio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class WelcomeAudioController extends Controller
{
    public function edit(): View
    {
        $ready = $this->ready();
        $settings = WebsiteSetting::current()['welcome_audio'];
        $assets = $ready
            ? MediaAsset::whereNotNull('audio_mime')->whereNull('archived_at')->orderBy('label')->get()
            : collect();

        return view('admin.settings.welcome-audio', [
            'ready' => $ready,
            'settings' => $settings,
            'assets' => $assets,
            'preview' => WelcomeAudio::source($settings),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless($this->ready(), 503, __('welcome-audio.pending'));

        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'volume' => ['required', 'integer', 'between:0,100'],
            'delay' => ['required', 'integer', 'between:0,30'],
            'scope' => ['required', Rule::in(['home', 'all'])],
            'frequency' => ['required', Rule::in(WelcomeAudio::FREQUENCIES)],
            'source' => ['required', Rule::in(['current', 'default', 'library', 'upload', 'remove'])],
            'media_id' => ['exclude_unless:source,library', 'required', 'uuid', Rule::exists('media_assets', 'id')->whereNotNull('audio_mime')->whereNull('archived_at')],
            'audio' => ['exclude_unless:source,upload', 'required', 'file', 'mimes:mp3,wav', 'extensions:mp3,wav', 'max:2048'],
        ]);

        $upload = null;
        if ($data['source'] === 'upload') {
            $file = $data['audio'];
            $mime = match ($file->getMimeType()) {
                'audio/mpeg', 'audio/mp3', 'audio/x-mpeg' => 'audio/mpeg',
                'audio/wav', 'audio/x-wav', 'audio/wave', 'audio/vnd.wave' => 'audio/wav',
                default => null,
            };
            if ($mime === null) {
                throw ValidationException::withMessages(['audio' => __('welcome-audio.invalid')]);
            }

            $id = (string) Str::uuid();
            $upload = [
                'id' => $id,
                'label' => Str::limit($file->getClientOriginalName(), 150, ''),
                'audio_mime' => $mime,
            ];
            if (! $file->storeAs('cms-media', MediaAsset::audioFilename($id, $mime), 'local')) {
                throw ValidationException::withMessages(['audio' => __('media.write_failed')]);
            }
        }

        try {
            DB::transaction(function () use ($data, $upload) {
                WebsiteSetting::firstOrCreate(['section' => 'welcome_audio'], ['content' => WelcomeAudio::defaults()]);
                $record = WebsiteSetting::whereKey('welcome_audio')->lockForUpdate()->firstOrFail();
                $settings = array_replace(WelcomeAudio::defaults(), $record->content);
                foreach (['enabled', 'volume', 'delay', 'scope', 'frequency'] as $field) {
                    $settings[$field] = $data[$field];
                }
                if ($data['source'] !== 'current') {
                    $settings['media_id'] = $upload['id'] ?? $data['media_id'] ?? null;
                    $settings['use_default'] = $data['source'] === 'default';
                    if ($upload) {
                        MediaAsset::create($upload);
                    }
                }
                $record->update(['content' => $settings]);
            });
        } catch (Throwable $exception) {
            if ($upload) {
                Storage::disk('local')->delete('cms-media/'.MediaAsset::audioFilename($upload['id'], $upload['audio_mime']));
            }
            throw $exception;
        }

        return to_route('admin.welcome-audio.edit')->with('status', __('settings.saved'));
    }

    private function ready(): bool
    {
        return Schema::hasTable('website_settings') && Schema::hasColumn('media_assets', 'audio_mime');
    }
}
