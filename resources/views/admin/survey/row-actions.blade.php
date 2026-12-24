@foreach (['up' => 'arrow-up', 'down' => 'arrow-down', 'duplicate' => 'copy', 'remove' => 'trash'] as $action => $icon)
    @continue($action === 'duplicate' && ! ($duplicate ?? true))
    <button type="button" data-action="{{ $action }}" class="btn btn-sm {{ $action === 'remove' ? 'btn-outline-danger' : 'btn-outline-secondary' }}"
            title="{{ __('cms.'.$action) }}" aria-label="{{ __('cms.'.$action) }}">
        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
    </button>
@endforeach
