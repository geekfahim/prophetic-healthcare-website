<?php

namespace App\Services;

class SurveyDefinition
{
    public const RESPONSES = ['yes', 'no', 'unsure'];

    public const GUIDANCE = ['sleep', 'body', 'mind', 'life', 'care', 'support'];

    public static function defaults(): array
    {
        $text = fn (string $key) => ['bn' => __($key, [], 'bn'), 'en' => __($key, [], 'en')];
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
            $categories[] = ['title' => $text('survey.'.$key), 'guardian' => $forGuardian, 'visible' => true, 'questions' => $questions];
        }

        return [
            'categories' => $categories,
            'answers' => array_map(fn ($kind) => ['text' => $text('survey.'.$kind), 'kind' => $kind], self::RESPONSES),
        ];
    }

    public static function forLocale(array $definition, string $locale): array
    {
        $localize = fn (array $text) => ($text[$locale] ?? null) ?: $text['bn'];
        $choices = fn (array $answers) => array_map(fn ($answer) => [
            'label' => $localize($answer['text']), 'kind' => $answer['kind'],
        ], $answers);

        $categories = [];
        foreach ($definition['categories'] as $category) {
            if (! $category['visible']) {
                continue;
            }
            $categories[] = [
                'title' => $localize($category['title']),
                'guardian' => (bool) $category['guardian'],
                'questions' => array_map(fn ($question) => [
                    'text' => $localize($question['text']),
                    'guidance' => $question['guidance'],
                    'answers' => $choices($question['answers'] ?: $definition['answers']),
                ], $category['questions']),
            ];
        }

        return $categories;
    }
}
