<?php

namespace App\Services;

class SiteLayout
{
    public static function menu(array $content, string $group): array
    {
        $defaults = config('site-layout.menus.'.$group);
        $items = collect($content['menus'][$group] ?? [])->keyBy('key');
        $order = $items->keys()->intersect(array_keys($defaults))->merge(array_keys($defaults))->unique();

        return $order->map(fn ($key) => [
            'key' => $key,
            'hidden' => (bool) ($items[$key]['hidden'] ?? false),
            'labels' => $items[$key]['labels'] ?? [],
            'translation' => $defaults[$key],
        ])->values()->all();
    }

    public static function label(array $overrides, string $locale, string $translation): string
    {
        return $overrides[$locale] ?? __($translation, [], $locale);
    }
}
