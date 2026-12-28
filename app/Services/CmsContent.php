<?php

namespace App\Services;

class CmsContent
{
    public const COLOR_RULE = 'regex:/\A#[0-9a-fA-F]{6}\z/';

    public static function regions(string $page): array
    {
        $detail = config('service-details.'.$page);
        if ($detail) {
            $regions = config('cms-regions.service');
            foreach ([
                'hero' => [$detail['title'], $detail['description'], $page.'.book_appointment', 'detail.learn_more'],
                'overview' => [...$detail['overview'], ...$detail['highlights'], 'prophetic.'.$detail['notice']],
                'options' => [$detail['options'], ...array_merge(...array_map(fn ($card) => array_slice($card, 2), $detail['cards']))],
                'process' => array_merge(...$detail['steps']),
                'faq' => array_merge(...$detail['questions']),
                'final' => [...$detail['cta'], $page.'.chat_on_whatsapp'],
            ] as $region => $copy) {
                $regions[$region]['copy'] = array_merge($regions[$region]['copy'] ?? [], $copy);
            }

            return $regions;
        }

        return config('cms-regions.'.$page, ['hero' => []]);
    }

    public static function fields(string $page): array
    {
        $fields = config('cms-copy.'.$page, []);
        $detail = config('service-details.'.$page);
        if ($detail === null) {
            return array_values(array_unique(array_merge($fields, ...array_column(self::regions($page), 'copy'))));
        }

        $copyFields = collect($detail)->flatten()
            ->filter(fn (string $key) => str_contains($key, '.'))
            ->merge(['detail.overview', 'detail.options', 'detail.process', 'detail.questions', 'detail.learn_more', 'detail.highlights', 'detail.booking', 'detail.choose_branch', 'detail.quran_sunnah', 'detail.appointment_service', 'detail.confirm_timing', 'detail.branches', 'detail.consult_first', 'detail.consult_heading', 'detail.ask_cost', 'home.and_we_send_down_of_the_quran']);

        return $copyFields->merge([$page.'.book_appointment', $page.'.chat_on_whatsapp'])
            ->merge(array_merge(...array_column(self::regions($page), 'copy')))
            ->unique()->values()->all();
    }

    public static function copy(array $snapshot, string $locale, string $key, array $replace = []): string
    {
        $value = $snapshot['copy'][$locale][$key] ?? $snapshot['copy']['bn'][$key] ?? null;

        return $value === null ? self::defaultText($key, $locale, $replace)
            : strtr($value, array_combine(array_map(fn ($name) => ':'.$name, array_keys($replace)), array_values($replace)));
    }

    public static function defaultText(string $key, string $locale, array $replace = []): string
    {
        $value = str_starts_with($key, 'prophetic.')
            ? config($key.'.'.$locale, '')
            : __($key, $replace, $locale);

        return is_array($value) ? implode("\n", $value) : (string) $value;
    }

    public static function style(array $settings, string $base = ''): string
    {
        $declarations = [$base];
        foreach (['background', 'text', 'accent'] as $field) {
            $color = $settings[$field] ?? '';
            if (preg_match(substr(self::COLOR_RULE, 6), $color)) {
                $declarations[] = '--cms-'.$field.':'.$color;
            }
        }
        if (! empty($settings['background_image'])) {
            $declarations[] = '--cms-image:url(\''.route('media.image', $settings['background_image']).'\')';
        }

        return implode(';', array_filter($declarations));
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

    public static function searchDescription(array $snapshot, string $locale): string
    {
        $manual = self::localized($snapshot['search_description'] ?? [], $locale);
        if (filled($manual)) {
            return $manual;
        }

        foreach ($snapshot['sections'] ?? [] as $section) {
            $body = self::localized($section['body'] ?? [], $locale);
            if (empty($section['hidden']) && filled($body)) {
                return \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($body), 160);
            }
        }

        return self::localized($snapshot['title'] ?? [], $locale);
    }
}
