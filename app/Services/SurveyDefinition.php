<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SurveyDefinition
{
    public const RESPONSES = ['yes', 'no'];
    public const GUIDANCE = ['sleep', 'body', 'mind', 'life', 'care', 'support'];

    public static function blank(array $title): array
    {
        return [
            'title' => $title, 'guardian' => false, 'questions' => [],
            'ranges' => [[
                'id' => (string) Str::uuid(), 'min' => 0, 'max' => 100, 'color' => '#225bb4',
                'title' => self::translations('survey-editor.default_title'),
                'description' => self::translations('survey-editor.default_description'),
                'recommendation' => self::translations('survey-editor.default_recommendation'),
                'cta_text' => [], 'cta_url' => null,
            ]],
        ];
    }

    public static function validate(array $definition): array
    {
        $rules = [
            'title' => ['required', 'array:bn,en'],
            'title.bn' => ['required', 'string', 'max:100'],
            'title.en' => ['nullable', 'string', 'max:100'],
            'guardian' => ['required', 'boolean'],
            'questions' => ['required', 'array', 'list', 'min:1', 'max:25'],
            'questions.*' => ['required', 'array:id,text,weight,guidance'],
            'questions.*.id' => ['nullable', 'uuid', 'distinct'],
            'questions.*.text' => ['required', 'array:bn,en'],
            'questions.*.text.bn' => ['required', 'string', 'max:350'],
            'questions.*.text.en' => ['nullable', 'string', 'max:350'],
            'questions.*.weight' => ['required', 'integer', 'between:1,100'],
            'questions.*.guidance' => ['nullable', Rule::in(self::GUIDANCE)],
            'ranges' => ['required', 'array', 'list', 'min:1'],
            'ranges.*' => ['required', 'array:id,min,max,title,description,recommendation,color,cta_text,cta_url'],
            'ranges.*.id' => ['nullable', 'uuid', 'distinct'],
            'ranges.*.min' => ['required', 'numeric', 'decimal:0,2', 'between:0,100'],
            'ranges.*.max' => ['required', 'numeric', 'decimal:0,2', 'between:0,100'],
            'ranges.*.color' => ['required', 'regex:/\A#[0-9a-fA-F]{6}\z/'],
            'ranges.*.cta_text' => ['nullable', 'array:bn,en'],
            'ranges.*.cta_text.bn' => ['nullable', 'required_with:ranges.*.cta_url,ranges.*.cta_text.en', 'string', 'max:120'],
            'ranges.*.cta_text.en' => ['nullable', 'string', 'max:120'],
            'ranges.*.cta_url' => ['nullable', 'required_with:ranges.*.cta_text.bn,ranges.*.cta_text.en', 'string', 'max:2048'],
        ];
        foreach (['title' => 120, 'description' => 2000, 'recommendation' => 2000] as $field => $limit) {
            $rules['ranges.*.'.$field] = ['required', 'array:bn,en'];
            $rules['ranges.*.'.$field.'.bn'] = ['required', 'string', 'max:'.$limit];
            $rules['ranges.*.'.$field.'.en'] = ['nullable', 'string', 'max:'.$limit];
        }
        $validated = Validator::make($definition, $rules)->validate();
        foreach ($validated['questions'] as &$question) {
            $question['id'] ??= (string) Str::uuid();
            $question['weight'] = (int) $question['weight'];
        }
        unset($question);

        usort($validated['ranges'], fn (array $a, array $b) => $a['min'] <=> $b['min']);
        $next = 0;
        foreach ($validated['ranges'] as &$range) {
            $range['id'] ??= (string) Str::uuid();
            $range['min'] = (float) $range['min'];
            $range['max'] = (float) $range['max'];
            $min = self::points($range['min']);
            $max = self::points($range['max']);
            if ($min !== $next || $max < $min) {
                throw ValidationException::withMessages(['ranges' => __('survey-editor.range_coverage')]);
            }
            $next = $max + 1;

            $url = $range['cta_url'] ?? null;
            if ($url !== null && $url !== '' && ! self::validUrl($url)) {
                throw ValidationException::withMessages(['ranges' => __('survey-editor.invalid_url')]);
            }
        }
        unset($range);
        if ($next !== 10001) {
            throw ValidationException::withMessages(['ranges' => __('survey-editor.range_coverage')]);
        }

        return $validated;
    }

    private static function validUrl(string $url): bool
    {
        if (preg_match('/[\x00-\x20\x7f\\\\]/', $url)) {
            return false;
        }
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return true;
        }

        return filter_var($url, FILTER_VALIDATE_URL) !== false
            && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['https', 'http'], true);
    }

    private static function points(float $percentage): int
    {
        return (int) round($percentage * 100);
    }

    public static function answerRules(): array
    {
        return [
            'answers' => ['required', 'array', 'list', 'max:25'],
            'answers.*' => ['required', 'string', Rule::in(self::RESPONSES)],
        ];
    }

    public static function score(array $definition, array $answers, string $locale): array
    {
        $questions = $definition['questions'];
        if (count($answers) !== count($questions) || ! array_is_list($answers) || array_diff($answers, self::RESPONSES)) {
            throw ValidationException::withMessages(['answers' => __('survey-editor.answer_all')]);
        }

        $score = 0;
        $total = array_sum(array_column($questions, 'weight'));
        $tips = [];
        foreach ($questions as $index => $question) {
            if ($answers[$index] === 'yes') {
                $score += $question['weight'];
                if (! empty($question['guidance'])) {
                    $tips[$question['guidance']] = __('survey.'.$question['guidance'].'_tip', [], $locale);
                }
            }
        }

        $percentage = self::points($score / $total * 100);
        foreach ($definition['ranges'] as $range) {
            if ($percentage >= self::points($range['min']) && $percentage <= self::points($range['max'])) {
                return [
                    'obtained' => $score, 'total' => $total, 'percentage' => $percentage / 100,
                    'range_id' => $range['id'], 'color' => $range['color'],
                    'title' => self::text($range['title'], $locale),
                    'description' => self::text($range['description'], $locale),
                    'recommendation' => self::text($range['recommendation'], $locale),
                    'cta_text' => self::text($range['cta_text'] ?? [], $locale),
                    'cta_url' => $range['cta_url'] ?? null,
                    'tips' => array_values($tips),
                ];
            }
        }

        throw new \LogicException('Published survey result ranges do not cover the score.');
    }

    public static function forLocale(array $definition, string $locale): array
    {
        return [
            'title' => self::text($definition['title'], $locale),
            'guardian' => (bool) $definition['guardian'],
            'questions' => array_map(fn (array $question) => [
                'text' => self::text($question['text'], $locale),
                'answers' => array_map(fn ($kind) => [
                    'kind' => $kind,
                    'label' => self::text($question['labels'][$kind] ?? [], $locale) ?: __('survey.'.$kind, [], $locale),
                ], self::RESPONSES),
            ], $definition['questions']),
        ];
    }

    public static function text(array $text, string $locale): string
    {
        return ($text[$locale] ?? null) ?: ($text['bn'] ?? '');
    }

    private static function translations(string $key): array
    {
        return ['bn' => __($key, [], 'bn'), 'en' => __($key, [], 'en')];
    }

    public static function importLegacy(array $stored): array
    {
        $published = $stored['published'] ?? self::legacyDefaults();
        $draft = $stored['draft'] ?? $published;
        $entries = [];
        $remaining = $draft['categories'] ?? [];
        foreach ($published['categories'] as $category) {
            $definition = self::convertCategory($category, $published['answers']);
            $draftDefinition = $definition;
            foreach ($remaining as $index => $candidate) {
                if (($candidate['title']['bn'] ?? null) === $category['title']['bn']) {
                    $draftDefinition = self::convertCategory($candidate, $draft['answers']);
                    unset($remaining[$index]);
                    break;
                }
            }
            $entries[] = ['draft' => $draftDefinition, 'published' => $definition, 'enabled' => (bool) $category['visible']];
        }
        foreach ($remaining as $category) {
            $entries[] = ['draft' => self::convertCategory($category, $draft['answers']), 'published' => null, 'enabled' => false];
        }

        return $entries;
    }

    private static function convertCategory(array $category, array $answers): array
    {
        $definition = self::blank($category['title']);
        $definition['guardian'] = (bool) $category['guardian'];
        foreach ($category['questions'] as $question) {
            $labels = [];
            foreach ($question['answers'] ?: $answers as $answer) {
                if (in_array($answer['kind'], self::RESPONSES, true)) {
                    $labels[$answer['kind']] ??= $answer['text'];
                }
            }
            $definition['questions'][] = [
                'id' => (string) Str::uuid(), 'text' => $question['text'], 'weight' => 1,
                'guidance' => $question['guidance'], 'labels' => $labels,
            ];
        }

        return $definition;
    }

    private static function legacyDefaults(): array
    {
        $adult = [
            'sleep' => 'sleep', 'rest' => 'sleep', 'body' => 'body', 'food' => 'body',
            'mind' => 'mind', 'focus' => 'life', 'life' => 'life', 'social' => 'life',
        ];
        $guardian = array_fill_keys(['csleep', 'crest', 'cfood', 'cbody', 'cmood', 'cplay', 'cfamily', 'clife'], 'care');
        $questionsBn = __('survey_questions', [], 'bn');
        $questionsEn = __('survey_questions', [], 'en');
        $categories = [];

        foreach (['general', 'eye', 'magic', 'jinn', 'thoughts', 'baby', 'child'] as $key) {
            $forGuardian = in_array($key, ['baby', 'child'], true);
            $questions = [];
            foreach ([$key => $forGuardian ? 'care' : 'mind'] + ($forGuardian ? $guardian : $adult) + ['support' => 'support'] as $question => $guidance) {
                $questions[] = ['text' => ['bn' => $questionsBn[$question], 'en' => $questionsEn[$question]], 'guidance' => $guidance, 'answers' => []];
            }
            $categories[] = ['title' => self::translations('survey.'.$key), 'guardian' => $forGuardian, 'visible' => true, 'questions' => $questions];
        }

        return ['categories' => $categories, 'answers' => []];
    }
}
