@php($isHidden = (bool) $hidden)
<input type="hidden" data-visibility-value name="{{ $name }}" value="{{ (int) $isHidden }}">
<button type="button" class="btn btn-sm {{ $isHidden ? 'btn-outline-secondary' : 'btn-outline-primary' }}"
        data-visibility-toggle aria-label="{{ __('cms.visibility') }}" aria-pressed="{{ $isHidden ? 'false' : 'true' }}">
    <i class="bi {{ $isHidden ? 'bi-eye-slash' : 'bi-eye' }}" aria-hidden="true"></i>
    <span data-visible-label @if($isHidden) hidden @endif>{{ __('cms.option_hidden_0') }}</span>
    <span data-hidden-label @unless($isHidden) hidden @endunless>{{ __('cms.option_hidden_1') }}</span>
</button>
