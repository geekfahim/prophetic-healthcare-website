<div class="mini hero-carousel" data-hero-carousel role="group" aria-label="{{ __('home.hero_carousel_label') }}">
    @foreach ([
        ['frontend/img/hijama-cups.webp', 'home.hijama_cups'],
        ['frontend/img/golden-quran.webp', 'home.golden_quran'],
        ['images/services/acupuncture.webp', 'home.acupuncture_equipment'],
        ['images/services/fire.webp', 'home.fire_cupping_equipment'],
    ] as [$image, $label])
        <img @class(['hero-carousel-slide', 'is-active' => $loop->first, 'is-acupuncture' => $loop->index === 2])
             src="{{ asset($image) }}" alt="{{ $copy($label) }}" @unless($loop->first) aria-hidden="true" @endunless decoding="async">
    @endforeach
    <div class="hero-carousel-controls" hidden>
        <button type="button" data-carousel-pause aria-label="{{ __('home.hero_carousel_pause') }}" aria-pressed="false">
            <span data-pause-icon aria-hidden="true">Ⅱ</span>
            <span data-play-icon aria-hidden="true" hidden>▶</span>
        </button>
        <button type="button" data-carousel-next aria-label="{{ __('home.hero_carousel_next') }}">@include('pages.button-icon', ['icon' => 'arrow'])</button>
    </div>
</div>
