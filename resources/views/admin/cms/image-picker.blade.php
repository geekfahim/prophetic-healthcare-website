<label class="d-block mb-2">
    <span class="form-label small">{{ $label }}</span>
    <select name="{{ $name }}" class="form-select">
        <option value="">{{ __('cms.default') }}</option>
        @foreach ($assets as $asset)
            <option value="{{ $asset->id }}" @selected($selected === $asset->id)>{{ $asset->label }}</option>
        @endforeach
    </select>
</label>
