<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class WebsiteSettingController extends Controller
{
    public function edit(string $section): View
    {
        if (! Schema::hasTable('website_settings')) {
            return view('admin.settings', ['section' => $section, 'values' => null]);
        }

        $defaults = WebsiteSetting::defaults()[$section];
        $values = array_replace($defaults, WebsiteSetting::find($section)?->content ?? []);

        return view('admin.settings', compact('section', 'values'));
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        abort_unless(Schema::hasTable('website_settings'), 503, __('settings.pending'));

        if ($section === 'contact') {
            $digits = array_combine(mb_str_split('০১২৩৪৫৬৭৮৯'), range(0, 9));
            foreach (['phone', 'whatsapp'] as $field) {
                $number = $request->input($field);
                if (is_string($number)) {
                    $request->merge([$field => strtr($number, $digits)]);
                }
            }
        }

        $name = ['required', 'string', 'max:120', 'not_regex:/[<>\x00-\x1F]/u'];
        $youtube = ['url:https', 'max:500', 'regex:~^https://(?:(?:www\.|m\.)?youtube\.com|youtu\.be)/[^\s]+$~i'];
        $rules = match ($section) {
            'general' => ['name_bn' => $name, 'name_en' => $name],
            'contact' => [
                'phone' => ['required', 'string', 'regex:/^01[3-9][0-9]{8}$/D'],
                'whatsapp' => ['present', 'nullable', 'string', 'regex:/^\+?[1-9][0-9]{7,14}$/D'],
                'email' => ['present', 'nullable', 'email:rfc', 'max:254'],
            ],
            'social' => [
                'facebook' => ['present', 'nullable', 'url:https', 'max:500', 'regex:~^https://(?:www\.|m\.)?facebook\.com/[^\s]+$~i'],
                'youtube' => ['present', 'nullable', ...$youtube],
                'reviews' => ['required', ...$youtube],
            ],
        };

        $messages = [];
        foreach ($rules as $field => $constraints) {
            $messages[$field.'.*'] = __('settings.invalid', ['field' => __('settings.'.$field)]);
        }
        $content = $request->validate($rules, $messages);
        WebsiteSetting::updateOrCreate(['section' => $section], compact('content'));

        return to_route('admin.settings.edit', $section)->with('status', __('settings.saved'));
    }
}
