    <aside class="col-xl-6 order-first order-xl-last sticky-top" style="top:1rem" aria-labelledby="cms-preview-heading">
        <div class="card">
            <div class="card-header bg-white d-flex gap-2 flex-wrap align-items-center">
                <h2 class="h6 mb-0 me-auto" id="cms-preview-heading">{{ __('cms.live_preview') }}</h2>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" id="cms-preview-language" aria-label="{{ __('cms.preview_language') }}">
                        @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $code => $label)
                            <option value="{{ $previewUrls[$code] }}"
                                    @selected(app()->getLocale() === $code)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <select class="form-select form-select-sm w-auto" id="cms-preview-viewport" aria-label="{{ __('cms.preview_device') }}">
                        <option value="1280">{{ __('cms.preview_desktop') }}</option>
                        <option value="390">{{ __('cms.preview_mobile') }}</option>
                    </select>
                </div>
            </div>
            <div class="px-3 py-2 small text-body-secondary" id="cms-preview-status" role="status"
                 data-loading="{{ __('cms.preview_loading') }}" data-ready="{{ __('cms.preview_ready') }}"
                 data-error="{{ __('cms.preview_error') }}">{{ __('cms.preview_loading') }}</div>
            <div id="cms-preview-stage" class="overflow-hidden rounded-bottom bg-body-tertiary">
                <iframe id="cms-preview-frame" class="d-block border-0 bg-white" sandbox="allow-same-origin"
                        title="{{ __('cms.live_preview') }}" style="transform-origin:top left"></iframe>
            </div>
        </div>
    </aside>
<style>
    #cms-preview-stage { height: clamp(10rem, 28vh, 22rem); }
    @media (min-width: 1200px) {
        #cms-preview-stage { height: clamp(18rem, 60vh, 44rem); }
    }
</style>
