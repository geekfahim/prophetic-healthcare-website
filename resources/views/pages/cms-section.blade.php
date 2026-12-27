@php
    $type = config('cms.sections.'.$section['type']);
    $localized = fn ($field) => \App\Services\CmsContent::localized($section[$field] ?? [], $locale);
    $withImage = $type['image'] && ! empty($section['image']);
    $image = $withImage ? ($cmsMedia[$section['image']] ?? null) : null;
    $withButton = $type['button'] && ! empty($section['url']) && $localized('label') !== '';
@endphp
<section @include('pages.cms-style', ['appearance' => $section['appearance'] ?? []]) @class(['bg-mist' => $section['background'] === 'mist', 'bg-navy' => $section['background'] === 'blue'])>
    <div @class(['wrap', 'split' => $withImage, 'rev' => $withImage && $section['layout'] === 'left'])>
        @if ($withImage)
            <div class="session-photo">
                <img width="760" height="504" loading="lazy"
                     src="{{ route('media.image', $section['image']) }}" alt="{{ $image?->{'alt_'.$locale} ?? $image?->alt_bn ?? '' }}">
            </div>
        @endif
        <div @class(['cms-centered' => $section['layout'] === 'center'])>
            <h2>{{ $localized('title') }}</h2>
            @if ($localized('body') !== '')
                <p style="white-space:pre-line">{{ $localized('body') }}</p>
            @endif
            @if ($localized('items') !== '')
                <ul>
                    @foreach (preg_split('/\R/u', $localized('items'), -1, PREG_SPLIT_NO_EMPTY) as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            @endif
            @if ($withButton)
                <p><a class="btn btn-primary" href="{{ $section['url'] }}">@include('pages.button-icon', ['icon' => 'arrow']) {{ $localized('label') }}</a></p>
            @endif
        </div>
    </div>
</section>
