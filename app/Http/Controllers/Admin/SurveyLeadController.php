<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SurveyLead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SurveyLeadController extends Controller
{
    public function index(): View
    {
        return view('admin.survey.leads', ['ready' => Schema::hasTable('survey_leads')]);
    }

    public function data(Request $request): JsonResponse
    {
        abort_unless(Schema::hasTable('survey_leads'), 503);
        $data = $request->validate([
            'draw' => ['required', 'integer', 'min:0'],
            'start' => ['required', 'integer', 'min:0'],
            'length' => ['required', 'integer', 'between:1,100'],
            'search.value' => ['nullable', 'string', 'max:120'],
        ]);
        $search = trim($data['search']['value'] ?? '');
        $query = SurveyLead::query();
        $total = $query->count();

        if ($search !== '') {
            $query->where(function ($matches) use ($search) {
                $pattern = '%'.strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
                foreach (['name', 'category_bn', 'category_en', 'result_bn', 'result_en'] as $column) {
                    $matches->orWhereRaw("{$column} LIKE ? ESCAPE '!'", [$pattern]);
                }
                $phone = SurveyLead::phoneNumber($search);
                if (ctype_digit($phone)) {
                    $matches->orWhere('phone', 'like', '%'.$phone.'%');
                }
            });
        }

        $locale = app()->getLocale() === 'bn' ? 'bn' : 'en';
        $filtered = $search === '' ? $total : (clone $query)->count();
        $records = $query->latest('id')->offset((int) $data['start'])->limit((int) $data['length'])->get()
            ->map(fn (SurveyLead $lead) => [
                'name' => $lead->name, 'phone' => $lead->phone,
                'category' => $lead->{'category_'.$locale},
                'started_at' => $lead->created_at->format('Y-m-d H:i'),
                'completed_at' => $lead->completed_at?->format('Y-m-d H:i'),
                'score' => $lead->percentage, 'result' => $lead->{'result_'.$locale},
            ]);

        return response()->json([
            'draw' => (int) $data['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $filtered, 'data' => $records,
        ])->header('Cache-Control', 'no-store, private');
    }
}
