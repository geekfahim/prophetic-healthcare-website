@php
    $saved = $seo->shareImage();
    $fallback = $seo->fallbackImage();
    $canonical = route($seo->page, ['locale' => $seo->locale]);
@endphp
<fieldset class="bg-white border rounded-3 p-3 p-md-4 mt-3" id="share-image"
          data-saved="{{ $saved['url'] ?? '' }}" data-fallback="{{ $fallback['url'] ?? '' }}"
          data-fallback-alt="{{ $fallback['alt'] ?? '' }}">
    <legend class="fs-5 fw-semibold">{{ __('seo.image') }}</legend>
    <div class="row g-3">
        <div class="col-lg-6">
            <label class="form-label" for="image">{{ __('seo.image') }}</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                   aria-describedby="image-help image-error">
            <div class="form-text" id="image-help">{{ __('seo.image_help') }}</div>
            <div id="image-error" class="text-danger" role="alert">@error('image'){{ $message }}@enderror</div>
            @if ($saved)
                <div class="form-check mt-2">
                    <input type="checkbox" class="form-check-input" id="remove_image" name="remove_image" value="1" @checked(old('remove_image'))>
                    <label class="form-check-label" for="remove_image">{{ __('seo.remove') }}</label>
                </div>
            @endif
            @if ($seo->page === 'home')
                <p class="form-text mb-0">{{ __('seo.home_default') }}</p>
            @endif
        </div>
        <div class="col-lg-6">
            <label class="form-label" for="image_alt">{{ __('seo.image_alt') }}</label>
            <input class="form-control" id="image_alt" name="image_alt" maxlength="255" lang="{{ $seo->locale }}"
                   value="{{ old('image_alt', $seo->image_alt) }}" aria-describedby="alt-help alt-error">
            <div id="alt-help" class="form-text">{{ __('seo.alt_help') }}</div>
            <div id="alt-error" role="alert" class="text-danger">@error('image_alt'){{ $message }}@enderror</div>
            <p id="image-source" hidden class="small mt-2">{{ __('seo.inherited') }}</p>
        </div>
    </div>
</fieldset>
<section class="mt-4" aria-labelledby="preview-title">
    <h2 class="fs-5" id="preview-title">{{ __('seo.previews') }}</h2>
    <p class="text-body-secondary small">{{ __('seo.approx') }}</p>
    <div class="row g-3">
        @foreach (['snippet','og','twitter'] as $type)
            <div class="col-lg-4">
                <h3 class="fs-6">{{ __('seo.'.$type) }}</h3>
                <article class="seo-preview bg-white border rounded-3 overflow-hidden" lang="{{ $seo->locale }}" data-preview="{{ $type }}">
                    @if ($type !== 'snippet')
                        <div class="seo-media">
                            <span class="text-secondary small" lang="{{ app()->getLocale() }}">{{ __('seo.no_image') }}</span>
                        </div>
                    @endif
                    <div class="p-3">
                        <small class="d-block text-secondary text-truncate" dir="ltr">{{ $type === 'snippet' ? $canonical : request()->getHost() }}</small>
                        <strong class="d-block fs-5 my-1"></strong>
                        <p class="mb-0 text-body-secondary"></p>
                    </div>
                </article>
                @if ($type === 'snippet')
                    <p id="noindex-note" class="text-danger small mt-2" hidden>{{ __('seo.hidden') }}</p>
                @endif
            </div>
        @endforeach
    </div>
</section>
