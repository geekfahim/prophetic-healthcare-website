<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageSeoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    public function rules(): array
    {
        $title = ['nullable', 'string', 'max:255'];
        $description = ['nullable', 'string', 'max:500'];

        return [
            'image' => [
                'bail', 'nullable', 'file', 'max:5120', 'image', 'mimes:jpg,jpeg,png,webp',
                'extensions:jpg,jpeg,png,webp', 'dimensions:max_width=4096,max_height=4096',
                Rule::prohibitedIf($this->boolean('remove_image')),
            ],
            'remove_image' => ['sometimes', 'boolean'],
            'image_alt' => ['nullable', 'required_with:image', 'string', 'max:255'],
            'slug' => [
                'bail', 'nullable', 'string', 'max:150',
                Rule::prohibitedIf($this->route('page') === 'home'),
                'regex:/^[a-z0-9\x{0980}-\x{09FF}]+(?:-[a-z0-9\x{0980}-\x{09FF}]+)*$/u',
                Rule::notIn(array_values(config('prophetic.pages'))),
                Rule::unique('page_seos')->where('locale', $this->route('language'))
                    ->whereNot('page', $this->route('page')),
            ],
            'indexable' => ['required', 'boolean'],
            'title' => $title,
            'description' => $description,
            'og_title' => $title,
            'og_description' => $description,
            'twitter_title' => $title,
            'twitter_description' => $description,
        ];
    }

    public function messages(): array
    {
        return [
            'image.*' => __('seo.invalid_image'),
            'image_alt.required_with' => __('seo.alt_required'),
            'slug.*' => __('seo.bad_slug'),
            'indexable.*' => __('seo.bad_index'),
            '*.max' => __('seo.too_long'),
            '*.string' => __('seo.text_only'),
        ];
    }
}
