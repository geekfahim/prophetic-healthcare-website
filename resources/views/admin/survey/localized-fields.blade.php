@foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $name)
    <label class="{{ $column ?? 'col-sm-6' }}">
        <span class="form-label small">{{ __($label) }} · {{ $name }}</span>
        @if ($multiline)
            <textarea class="form-control form-control-sm" rows="2" maxlength="{{ $limit }}" data-language="{{ $code }}" lang="{{ $code }}"></textarea>
        @else
            <input class="form-control form-control-sm" type="text" maxlength="{{ $limit }}" data-language="{{ $code }}" lang="{{ $code }}">
        @endif
    </label>
@endforeach
