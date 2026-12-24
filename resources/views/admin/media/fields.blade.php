@foreach (['label' => 160, 'alt_bn' => 255, 'alt_en' => 255] as $field => $limit)
    <div class="mb-3">
        <label for="{{ $field }}" class="form-label">{{ __("media.$field") }}</label>
        <input id="{{ $field }}" name="{{ $field }}" maxlength="{{ $limit }}"
               value="{{ old($field, $asset?->{$field}) }}" @required($field === 'label')
               @class(['form-control', 'is-invalid' => $errors->has($field)])
               @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
        @error($field)<div class="invalid-feedback" id="{{ $field }}-error">{{ $message }}</div>@enderror
    </div>
@endforeach
