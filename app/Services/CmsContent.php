<?php

namespace App\Services;

class CmsContent
{
    public static function fields(string $page): array
    {
        $fields = config('cms-copy.'.$page, []);
        $detail = config('service-details.'.$page);
        if ($detail === null) {
            return $fields;
        }

        $copyFields = collect($detail)->flatten()
            ->filter(fn (string $key) => str_contains($key, '.'))
            ->merge(['detail.overview', 'detail.options', 'detail.process', 'detail.questions', 'detail.learn_more', 'detail.highlights', 'detail.booking', 'detail.choose_branch', 'detail.quran_sunnah', 'detail.appointment_service', 'detail.confirm_timing', 'detail.branches', 'detail.consult_first', 'detail.consult_heading', 'detail.ask_cost', 'home.and_we_send_down_of_the_quran']);

        return $copyFields->merge([$page.'.book_appointment', $page.'.chat_on_whatsapp'])
            ->unique()->values()->all();
    }

    public static function copy(array $snapshot, string $locale, string $key, array $replace = []): string
    {
        return $snapshot['copy'][$locale][$key]
            ?? $snapshot['copy']['bn'][$key]
            ?? __($key, $replace, $locale);
    }

    public static function homeSections(array $snapshot): array
    {
        $defaults = array_keys(config('cms.home_sections'));
        $items = collect($snapshot['home_sections'] ?? [])->keyBy('key');
        $order = $items->keys()->intersect($defaults)->merge($defaults)->unique();

        return $order->map(fn ($key) => [
            'key' => $key,
            'hidden' => (bool) ($items[$key]['hidden'] ?? false),
        ])->values()->all();
    }

    public static function localized(array $values, string $locale): string
    {
        return $values[$locale] ?? $values['bn'] ?? '';
    }
}
