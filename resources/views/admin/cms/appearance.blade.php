<div class="row g-2 mb-3">
    @foreach (['background', 'text', 'accent'] as $color)
        <label class="col-sm-4">
            <span class="form-label small">{{ __('cms.colors.'.$color) }}</span>
            <input class="form-control font-monospace" name="{{ $name }}[{{ $color }}]" value="{{ $values[$color] ?? '' }}"
                   maxlength="7" pattern="#[0-9a-fA-F]{6}" placeholder="{{ __('cms.theme_default') }}">
        </label>
    @endforeach
</div>
