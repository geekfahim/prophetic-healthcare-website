<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use App\Models\WebsiteSetting;
use App\Services\RuqyahPlaylist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RuqyahAudioController extends Controller
{
    public function edit(RuqyahPlaylist $playlists): View
    {
        $settings = WebsiteSetting::current()['ruqyah_audio'];

        return view('admin.settings.ruqyah-audio', [
            'ready' => Schema::hasTable('website_settings') && MediaAsset::audioReady(),
            'playlist' => $settings['playlist'],
            'tracks' => $playlists->tracks($settings['playlist']),
            'recordings' => $settings['recordings'],
            'assets' => MediaAsset::audioReady()
                ? MediaAsset::whereNotNull('audio_mime')->whereNull('archived_at')->orderBy('label')->get(['id', 'label'])
                : collect(),
        ]);
    }

    public function update(Request $request, RuqyahPlaylist $playlists): RedirectResponse
    {
        abort_unless(Schema::hasTable('website_settings'), 503);
        $url = $request->validate(['playlist_url' => ['present', 'nullable', 'string', 'max:2048']])['playlist_url'] ?? null;
        $playlist = $url ? RuqyahPlaylist::id($url) : null;

        if ($url && $playlist === null) {
            throw ValidationException::withMessages(['playlist_url' => __('ruqyah_audio.invalid_url')]);
        }
        if ($playlist && config('prophetic.youtube_data_api_key')) {
            $playlists->tracks($playlist, refresh: true);
        }

        DB::transaction(function () use ($playlist) {
            WebsiteSetting::firstOrCreate(['section' => 'ruqyah_audio'], ['content' => WebsiteSetting::defaults()['ruqyah_audio']]);
            $record = WebsiteSetting::whereKey('ruqyah_audio')->lockForUpdate()->firstOrFail();
            if ($record->content['playlist'] !== $playlist) {
                $record->update(['content' => ['playlist' => $playlist, 'recordings' => []]]);
            }
        });

        return to_route('admin.ruqyah-audio.edit')->with('status', __('settings.saved'));
    }

    public function recording(Request $request, string $video, RuqyahPlaylist $playlists): RedirectResponse
    {
        abort_unless(Schema::hasTable('website_settings') && MediaAsset::audioReady(), 503);
        $data = $request->validate([
            'playlist' => ['required', 'string', 'max:100'],
            'media_id' => ['nullable', 'uuid', Rule::exists('media_assets', 'id')->whereNotNull('audio_mime')->whereNull('archived_at')],
        ]);
        $playlist = WebsiteSetting::current()['ruqyah_audio']['playlist'];
        abort_unless($playlist === $data['playlist'] && isset($playlists->tracks($playlist)[$video]), 409);

        DB::transaction(function () use ($data, $video, $playlist) {
            $record = WebsiteSetting::whereKey('ruqyah_audio')->lockForUpdate()->firstOrFail();
            $content = $record->content;
            abort_unless($content['playlist'] === $playlist, 409);
            if (empty($data['media_id'])) {
                unset($content['recordings'][$video]);
            } else {
                $content['recordings'][$video] = $data['media_id'];
            }
            $record->update(['content' => $content]);
        });

        return to_route('admin.ruqyah-audio.edit')->with('status', __('settings.saved'));
    }
}
