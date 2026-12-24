<?php

namespace App\Services;

class WelcomeAudio
{
    public const FREQUENCIES = ['daily', 'session', 'once', 'always'];

    public static function defaults(): array
    {
        return [
            'enabled' => true,
            'volume' => 60,
            'delay' => 0,
            'scope' => 'home',
            'frequency' => 'daily',
            'media_id' => null,
            'use_default' => true,
        ];
    }

    public static function source(array $settings): ?string
    {
        if ($settings['media_id']) {
            return route('media.audio', $settings['media_id']);
        }

        return $settings['use_default'] ? asset('frontend/audio/assalamu-alaikum.wav') : null;
    }

    public static function forPage(array $settings, string $page, bool $preview): ?array
    {
        if ($preview || ! $settings['enabled'] || ($settings['scope'] === 'home' && $page !== 'home')) {
            return null;
        }

        $url = self::source($settings);

        return $url ? [
            'url' => $url,
            'volume' => $settings['volume'],
            'delay' => $settings['delay'],
            'frequency' => $settings['frequency'],
        ] : null;
    }
}
