<fieldset class="border rounded-3 p-3 mb-3" data-section>
    <legend class="fs-6 fw-semibold">{{ __('cms.section') }}</legend>
    <div class="row g-3">
        @foreach (['type' => array_keys(config('cms.sections')), 'layout' => config('cms.layouts'), 'background' => config('cms.backgrounds')] as $field => $values)
            <label class="col-md-3">
                <span class="form-label">{{ __('cms.'.$field) }}</span>
                <select class="form-select" name="sections[{{ $index }}][{{ $field }}]">
                    @foreach ($values as $value)
                        <option value="{{ $value }}" @selected((string) ($section[$field] ?? '') === (string) $value)>{{ __('cms.option_'.$field.'_'.$value) }}</option>
                    @endforeach
                </select>
            </label>
        @endforeach
        @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $language => $label)
            <div class="col-md-6" lang="{{ $language }}">
                <strong>{{ $label }}</strong>
                @foreach (['title' => 160, 'body' => 4000, 'items' => 2000, 'label' => 100] as $field => $limit)
                    <label class="d-block mt-2">
                        <span class="form-label">{{ __('cms.'.$field) }}</span>
                        @if (in_array($field, ['body', 'items'], true))
                            <textarea class="form-control" name="sections[{{ $index }}][{{ $field }}][{{ $language }}]" maxlength="{{ $limit }}" rows="2">{{ $section[$field][$language] ?? '' }}</textarea>
                        @else
                            <input class="form-control" name="sections[{{ $index }}][{{ $field }}][{{ $language }}]" maxlength="{{ $limit }}" value="{{ $section[$field][$language] ?? '' }}" @required($field === 'title' && $language === 'bn')>
                        @endif
                    </label>
                @endforeach
            </div>
        @endforeach
        <label class="col-md-6">
            <span class="form-label">{{ __('cms.image') }}</span>
            <select class="form-select" name="sections[{{ $index }}][image]">
                <option value="">{{ __('cms.none') }}</option>
                @foreach ($assets as $asset)
                    <option value="{{ $asset->id }}" @selected(($section['image'] ?? null) === $asset->id)>{{ $asset->label }}</option>
                @endforeach
            </select>
        </label>
        <label class="col-md-6">
            <span class="form-label">{{ __('cms.url') }}</span>
            <input type="url" class="form-control" maxlength="500" name="sections[{{ $index }}][url]" value="{{ $section['url'] ?? '' }}">
        </label>
    </div>
    <div class="mt-3">
        @include('admin.cms.appearance', ['name' => "sections[$index][appearance]", 'values' => $section['appearance'] ?? []])
    </div>
    <div class="d-flex flex-wrap gap-2 mt-3">
        @include('admin.cms.visibility', ['name' => "sections[$index][hidden]", 'hidden' => $section['hidden'] ?? false])
        @foreach (['up','down','duplicate','remove'] as $action)
            <button type="button" class="btn btn-outline-secondary btn-sm" data-section-action="{{ $action }}">{{ __('cms.'.$action) }}</button>
        @endforeach
    </div>
</fieldset>
