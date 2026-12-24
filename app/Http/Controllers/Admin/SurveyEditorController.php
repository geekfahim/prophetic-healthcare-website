<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PageController;
use App\Models\CmsPage;
use App\Models\WebsiteSetting;
use App\Services\SurveyDefinition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SurveyEditorController extends Controller
{
    public function edit(): View
    {
        $stored = WebsiteSetting::current()['survey'];

        return view('admin.survey.edit', [
            'ready' => Schema::hasTable('website_settings'),
            'definition' => $stored['draft'] ?? $stored['published'] ?? SurveyDefinition::defaults(),
            'revision' => $stored['revision'] ?? 0,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('website_settings'), 503, __('settings.pending'));
        $request->validate([
            'definition' => ['required', 'string', 'json', 'max:600000'],
            'revision' => ['required', 'integer', 'min:0'],
            'action' => ['required', Rule::in(['draft', 'publish'])],
        ]);

        $data = json_decode($request->string('definition')->toString(), true);
        if (! is_array($data)) {
            throw ValidationException::withMessages(['definition' => __('survey-editor.invalid')]);
        }

        $rules = [
            'categories' => ['required', 'array', 'list', 'max:15'],
            'categories.*' => ['array:title,visible,guardian,questions'],
            'categories.*.title' => ['required', 'array:bn,en'],
            'categories.*.title.bn' => ['required', 'string', 'max:100'],
            'categories.*.title.en' => ['nullable', 'string', 'max:100'],
            'categories.*.visible' => ['required', 'boolean'],
            'categories.*.guardian' => ['required', 'boolean'],
            'categories.*.questions' => ['required', 'array', 'list', 'max:25'],
            'categories.*.questions.*' => ['array:text,guidance,answers'],
            'categories.*.questions.*.text' => ['required', 'array:bn,en'],
            'categories.*.questions.*.text.bn' => ['required', 'string', 'max:350'],
            'categories.*.questions.*.text.en' => ['nullable', 'string', 'max:350'],
            'categories.*.questions.*.guidance' => ['required', Rule::in(SurveyDefinition::GUIDANCE)],
            'answers' => ['required', 'array', 'list', 'min:2', 'max:6'],
            'categories.*.questions.*.answers' => ['present', 'array', 'list', 'min:0', 'max:6'],
        ];
        foreach (['answers', 'categories.*.questions.*.answers'] as $path) {
            $rules[$path.'.*'] = ['array:text,kind'];
            $rules[$path.'.*.text'] = ['required', 'array:bn,en'];
            $rules[$path.'.*.text.bn'] = ['required', 'string', 'max:120'];
            $rules[$path.'.*.text.en'] = ['nullable', 'string', 'max:120'];
            $rules[$path.'.*.kind'] = ['required', Rule::in(SurveyDefinition::RESPONSES)];
        }
        $definition = Validator::make($data, $rules)->validate();
        foreach ($definition['categories'] as $category) {
            foreach ($category['questions'] as $question) {
                if (count($question['answers']) === 1) {
                    throw ValidationException::withMessages(['definition' => __('survey-editor.answer_min')]);
                }
            }
        }

        $publish = $request->input('action') === 'publish';
        if ($publish && ! collect($definition['categories'])->contains(fn ($category) => (bool) $category['visible'])) {
            throw ValidationException::withMessages(['definition' => __('survey-editor.visible_min')]);
        }

        DB::transaction(function () use ($definition, $request, $publish) {
            WebsiteSetting::firstOrCreate(['section' => 'survey'], ['content' => []]);
            $record = WebsiteSetting::whereKey('survey')->lockForUpdate()->firstOrFail();
            $stored = $record->content;
            abort_if(($stored['revision'] ?? 0) !== $request->integer('revision'), 409, __('cms.conflict'));
            $stored['revision'] = ($stored['revision'] ?? 0) + 1;
            $stored['draft'] = $definition;
            if ($publish) {
                $stored['published'] = $definition;
            }
            $record->update(['content' => $stored]);
        });

        return to_route('admin.survey.edit')->with('status', __($publish ? 'cms.publish_done' : 'cms.draft_done'));
    }

    public function preview(string $language, PageController $pages): View
    {
        $stored = WebsiteSetting::current()['survey'];
        $page = CmsPage::forPublicPage('survey', true) ?? new CmsPage(['key' => 'survey', 'built_in' => true]);
        $page->draft = $page->published ?? [];

        return $pages->preview($page, $language, survey: $stored['draft'] ?? $stored['published'] ?? SurveyDefinition::defaults());
    }
}
