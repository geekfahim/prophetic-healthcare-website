<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PageController;
use App\Models\CmsPage;
use App\Models\Survey;
use App\Services\SurveyDefinition;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SurveyEditorController extends Controller
{
    public function index(): View
    {
        $surveys = Schema::hasTable('surveys')
            ? Survey::orderBy('position')->orderBy('id')->get()
            : null;

        return view('admin.survey.index', compact('surveys'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('surveys'), 503, __('settings.pending'));
        $data = $request->validate([
            'title' => ['required', 'array:bn,en'],
            'title.bn' => ['required', 'string', 'max:100'],
            'title.en' => ['nullable', 'string', 'max:100'],
        ]);
        $survey = Survey::create([
            'draft' => SurveyDefinition::blank($data['title']),
            'position' => Survey::max('position') + 1,
        ]);

        return to_route('admin.survey.edit', $survey);
    }

    public function edit(Survey $survey): View
    {
        return view('admin.survey.edit', ['survey' => $survey, 'definition' => $survey->draft, 'revision' => $survey->revision]);
    }

    public function update(Request $request, Survey $survey): RedirectResponse
    {
        $request->validate([
            'definition' => ['required', 'string', 'json', 'max:1000000'],
            'revision' => ['required', 'integer', 'min:0'],
            'action' => ['required', Rule::in(['draft', 'publish'])],
        ]);

        $payload = json_decode($request->string('definition')->toString(), true);
        $definition = SurveyDefinition::validate(is_array($payload) ? $payload : []);
        $publish = $request->input('action') === 'publish';

        DB::transaction(function () use ($definition, $request, $publish, $survey) {
            $record = Survey::whereKey($survey->id)->lockForUpdate()->firstOrFail();
            abort_if($record->revision !== $request->integer('revision'), 409, __('cms.conflict'));

            $previous = collect($record->draft['questions'])->keyBy('id');
            foreach ($definition['questions'] as &$question) {
                $question['labels'] = $previous->get($question['id'])['labels'] ?? [];
            }
            unset($question);
            $record->draft = $definition;
            $record->revision++;
            if ($publish) {
                $current = $record->currentPublication;
                if (! $current || $current->definition != $definition) {
                    $publication = $record->publications()->create([
                        'version' => ($current?->version ?? 0) + 1, 'definition' => $definition,
                    ]);
                    $record->current_publication_id = $publication->id;
                }
                $record->enabled = true;
            }
            $record->save();
        }, 3);

        return to_route('admin.survey.edit', $survey)->with('status', __($publish ? 'cms.publish_done' : 'cms.draft_done'));
    }

    public function move(Request $request, Survey $survey): RedirectResponse
    {
        $data = $request->validate(['direction' => ['required', Rule::in(['up', 'down'])]]);

        DB::transaction(function () use ($data, $survey) {
            $ordered = Survey::orderBy('position')->orderBy('id')->lockForUpdate()->get();
            $index = $ordered->search(fn (Survey $item) => $item->id === $survey->id);
            $other = $index + ($data['direction'] === 'up' ? -1 : 1);
            if (! isset($ordered[$other])) {
                return;
            }

            $items = $ordered->all();
            [$items[$index], $items[$other]] = [$items[$other], $items[$index]];
            foreach ($items as $position => $item) {
                if ($item->position !== $position + 1) {
                    $item->update(['position' => $position + 1]);
                }
            }
        }, 3);

        return to_route('admin.survey.index');
    }

    public function visibility(Request $request, Survey $survey): RedirectResponse
    {
        $data = $request->validate(['enabled' => ['required', 'boolean']]);
        abort_unless($survey->current_publication_id, 409);
        $survey->update(['enabled' => $data['enabled']]);

        return to_route('admin.survey.index')->with('status', __('settings.saved'));
    }

    public function duplicate(Survey $survey): RedirectResponse
    {
        $draft = $survey->draft;
        foreach (['bn', 'en'] as $language) {
            $draft['title'][$language] = Str::limit(SurveyDefinition::text($draft['title'], $language), 86, '').' · '.__('survey-editor.copy', [], $language);
        }
        $copy = Survey::create(['draft' => $draft, 'position' => Survey::max('position') + 1]);

        return to_route('admin.survey.edit', $copy);
    }

    public function preview(Survey $survey, string $language, PageController $pages): View
    {
        $page = CmsPage::forPublicPage('survey', true) ?? new CmsPage(['key' => 'survey', 'built_in' => true]);
        $page->draft = $page->published ?? [];
        $topics = $survey->draft['questions'] ? [SurveyDefinition::forLocale($survey->draft, $language) + [
            'start' => null, 'revision' => $survey->revision,
            'submit' => route('admin.survey.preview-score', ['survey' => $survey, 'language' => $language]),
        ]] : [];

        return $pages->preview($page, $language, survey: $topics);
    }

    public function previewScore(Request $request, Survey $survey, string $language): JsonResponse
    {
        $data = $request->validate(['revision' => ['required', 'integer', 'min:0']] + SurveyDefinition::answerRules());
        abort_if($request->integer('revision') !== $survey->revision || ! $survey->draft['questions'], 409, __('survey-editor.changed', [], $language));

        return response()->json(SurveyDefinition::score($survey->draft, $data['answers'], $language))->header('Cache-Control', 'no-store');
    }

    public function analytics(Request $request, Survey $survey): View
    {
        $versions = $survey->publications()->orderByDesc('version')->get();
        $version = $request->filled('version') ? $versions->firstWhere('version', $request->integer('version')) : $versions->first();
        abort_if($request->filled('version') && ! $version, 404);
        $metrics = $version
            ? DB::table('survey_metrics')->where('publication_id', $version->id)->pluck('count', 'bucket')
            : collect();
        $started = (int) $metrics->get('started', 0);
        $completed = (int) $metrics->get('completed', 0);
        $completion = $started ? round($completed / $started * 100, 1) : null;

        return view('admin.survey.analytics', compact('survey', 'versions', 'version', 'metrics', 'started', 'completed', 'completion'));
    }
}
