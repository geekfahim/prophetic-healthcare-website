<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\SurveyLead;
use App\Services\SurveyAnalytics;
use App\Services\SurveyDefinition;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SurveyResponseController extends Controller
{
    public function start(Request $request, string $locale, Survey $survey): JsonResponse
    {
        if (is_string($request->input('phone')) && mb_strlen($request->input('phone')) <= 40) {
            $request->merge(['phone' => SurveyLead::phoneNumber($request->input('phone'))]);
        }
        $data = $request->validate([
            'publication' => ['required', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/\A01[3-9][0-9]{8}\z/'],
            'consent' => ['required', 'accepted'],
        ], ['phone.regex' => __('survey-editor.phone_format'), 'consent.accepted' => __('survey-editor.consent_required')], [
            'name' => __('survey.name'), 'phone' => __('survey.phone'), 'consent' => __('survey-editor.follow_up_consent'),
        ]);

        return DB::transaction(function () use ($request, $survey, $data, $locale) {
            $current = Survey::whereKey($survey->id)->lockForUpdate()->firstOrFail();
            abort_unless($current->enabled && $current->current_publication_id === $request->integer('publication'), 409, __('survey-editor.changed'));

            $title = $current->currentPublication->definition['title'];
            $lead = SurveyLead::create([
                'publication_id' => $current->current_publication_id,
                'name' => $data['name'], 'phone' => $data['phone'],
                'category_bn' => SurveyDefinition::text($title, 'bn'), 'category_en' => SurveyDefinition::text($title, 'en'),
                'consent_locale' => $locale, 'consented_at' => now(),
            ]);
            $token = Str::random(64);
            DB::table('survey_attempts')->insert([
                'token_hash' => hash('sha256', $token), 'publication_id' => $current->current_publication_id,
                'lead_id' => $lead->id, 'expires_at' => now()->addHours(24),
            ]);
            SurveyAnalytics::count($current->current_publication_id, ['started']);

            return response()->json(['token' => $token])->header('Cache-Control', 'no-store');
        }, 3);
    }

    public function submit(Request $request, string $locale, Survey $survey): JsonResponse
    {
        $data = $request->validate(['token' => ['required', 'string', 'size:64', 'alpha_num:ascii']] + SurveyDefinition::answerRules());

        return DB::transaction(function () use ($data, $survey, $locale) {
            $query = DB::table('survey_attempts')->where('token_hash', hash('sha256', $data['token']));
            $attempt = (clone $query)->where('expires_at', '>', now())->lockForUpdate()->first();
            $publication = $attempt ? $survey->publications()->find($attempt->publication_id) : null;
            abort_unless($publication, 409, __('survey-editor.changed'));

            $result = SurveyDefinition::score($publication->definition, $data['answers'], $locale);
            if (! $attempt->completed) {
                $buckets = ['completed', 'range:'.$result['range_id']];
                foreach ($publication->definition['questions'] as $index => $question) {
                    $buckets[] = 'question:'.$question['id'].':'.$data['answers'][$index];
                }
                SurveyAnalytics::count($publication->id, $buckets);
                if ($attempt->lead_id !== null) {
                    $range = collect($publication->definition['ranges'])->firstWhere('id', $result['range_id']);
                    SurveyLead::whereKey($attempt->lead_id)->update([
                        'completed_at' => now(), 'obtained_score' => $result['obtained'], 'possible_score' => $result['total'],
                        'percentage' => $result['percentage'], 'result_bn' => SurveyDefinition::text($range['title'], 'bn'),
                        'result_en' => SurveyDefinition::text($range['title'], 'en'),
                    ]);
                }
                $query->update(['completed' => true]);
            }

            return response()->json($result)->header('Cache-Control', 'no-store');
        }, 3);
    }
}
