<?php

namespace App\Services;

use App\Models\MediaAsset;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class RuqyahPlaylist
{
    public static function id(string $url): ?string
    {
        $parts = parse_url($url);
        if (($parts['scheme'] ?? '') !== 'https' || ! in_array(strtolower($parts['host'] ?? ''), ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'], true)) {
            return null;
        }

        parse_str($parts['query'] ?? '', $query);
        $id = $query['list'] ?? null;

        return is_string($id) && preg_match('/\A[A-Za-z0-9_-]{2,100}\z/', $id) ? $id : null;
    }

    public static function url(string $id): string
    {
        return 'https://www.youtube.com/playlist?list='.rawurlencode($id);
    }

    public static function watchUrl(string $video): string
    {
        return 'https://www.youtube.com/watch?v='.rawurlencode($video);
    }

    public function videoTitles(array $videos): array
    {
        $titles = [];
        $pending = [];
        foreach ($videos as $video) {
            $cached = Cache::get('ruqyah-video-title:'.$video);
            if (is_string($cached)) {
                $titles[$video] = $cached;
            } else {
                $pending[] = $video;
            }
        }

        if ($pending) {
            $responses = Http::pool(fn (Pool $pool) => array_map(
                fn (string $video) => $pool->as($video)->acceptJson()->connectTimeout(2)->timeout(4)
                    ->get('https://www.youtube.com/oembed', ['url' => self::watchUrl($video), 'format' => 'json']),
                $pending,
            ), concurrency: 6);

            foreach ($responses as $video => $response) {
                $title = $response instanceof Response && $response->successful() ? $response->json('title') : null;
                if (is_string($title) && trim($title) !== '') {
                    $titles[$video] = trim($title);
                    Cache::put('ruqyah-video-title:'.$video, $titles[$video], now()->addDay());
                } elseif ($response instanceof Response && in_array($response->status(), [401, 403, 404], true)) {
                    Cache::put('ruqyah-video-title:'.$video, '', now()->addHour());
                }
            }
        }

        return array_filter($titles);
    }

    public function tracks(?string $id, bool $refresh = false): ?array
    {
        if ($id === null) {
            return [];
        }
        $apiKey = config('prophetic.youtube_data_api_key');
        if (! $apiKey) {
            return null;
        }

        $key = 'ruqyah-playlist:'.$id;
        if (! $refresh && is_array($cached = Cache::get($key))) {
            return $cached['tracks'];
        }

        try {
            $tracks = [];
            $pageToken = null;
            do {
                $page = Http::acceptJson()->connectTimeout(3)->timeout(6)->get('https://www.googleapis.com/youtube/v3/playlistItems', array_filter([
                    'part' => 'snippet,status', 'playlistId' => $id, 'maxResults' => 50,
                    'pageToken' => $pageToken, 'key' => $apiKey,
                    'fields' => 'nextPageToken,items(snippet(title,resourceId/videoId),status/privacyStatus)',
                ]))->throw()->json();

                foreach ($page['items'] ?? [] as $item) {
                    $video = $item['snippet']['resourceId']['videoId'] ?? '';
                    $title = trim($item['snippet']['title'] ?? '');
                    if ($title !== '' && preg_match('/\A[A-Za-z0-9_-]{11}\z/', $video) && ($item['status']['privacyStatus'] ?? '') !== 'private') {
                        $tracks[$video] = $title;
                    }
                }
                $pageToken = $page['nextPageToken'] ?? null;
            } while ($pageToken);
        } catch (ConnectionException|RequestException) {
            if (! $refresh) {
                Cache::put($key, ['tracks' => null], now()->addMinutes(5));
            }

            return null;
        }

        Cache::put($key, ['tracks' => $tracks], now()->addDay());

        return $tracks;
    }

    public function catalog(array $settings): array
    {
        $titles = $this->tracks($settings['playlist']);
        $recordings = array_intersect_key($settings['recordings'], $titles ?? []);
        $assetIds = $recordings && MediaAsset::audioReady()
            ? MediaAsset::whereIn('id', $recordings)->whereNotNull('audio_mime')->whereNull('archived_at')->pluck('id')->flip()
            : collect();

        return [
            'id' => $settings['playlist'],
            'playlist' => $settings['playlist'] ? self::url($settings['playlist']) : null,
            'tracks' => collect($titles)->map(fn ($title, $video) => [
                'id' => $video, 'title' => $title,
                'audio' => $assetIds->has($recordings[$video] ?? '') ? route('media.audio', $recordings[$video]) : null,
            ])->values(),
        ];
    }
}
