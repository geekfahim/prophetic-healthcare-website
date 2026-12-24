@extends('layouts.frontend')

@section('content')
@php
    $products = config('supplements');
    $formatPrice = fn (int $price) => $locale === 'bn'
        ? strtr(number_format($price), array_combine(range(0, 9), mb_str_split('০১২৩৪৫৬৭৮৯')))
        : number_format($price);
    $orderUrl = fn (string $message) => $whatsapp.'?'.http_build_query(['text' => $message], '', '&', PHP_QUERY_RFC3986);
@endphp

<div class="supplement-page">
    <section class="phero supplement-hero">
        @include('pages.hero-particles')
        <div class="wrap supplement-hero-layout">
            <div>
                <div class="crumb">
                    <a href="{{ route('home') }}">{{ __('nav.home') }}</a>
                    <span aria-hidden="true">/</span>
                    {{ __('nav.supplements') }}
                </div>
                <h1>{{ $copy('supplement.title') }}</h1>
                <p>{{ $copy('meta.supplements') }}</p>
                <div class="supplement-hero-actions">
                    <a class="btn btn-mint" href="#supplement-products">@include('pages.button-icon', ['icon' => 'down']) {{ $copy('supplement.browse') }}</a>
                    <a class="btn btn-ghost" href="{{ $orderUrl(__('supplement.general_message')) }}" target="_blank" rel="noopener noreferrer">@include('pages.wa-icon') {{ $copy('supplement.ask') }}</a>
                </div>
            </div>
            <div class="supplement-hero-art">
                <img src="{{ empty($cmsSnapshot['hero_image']) ? asset('images/services/supplements.webp') : route('media.image', $cmsSnapshot['hero_image']) }}" width="448" height="276" alt="{{ $cmsHeroAlt ?? '' }}" fetchpriority="high">
            </div>
        </div>
    </section>

    <section class="supplement-catalog" id="supplement-products" aria-labelledby="supplement-catalog-heading">
        <div class="wrap">
            <header class="supplement-catalog-heading">
                <h2 id="supplement-catalog-heading">{{ $copy('supplement.products') }}</h2>
                <p>{{ $copy('supplement.price_note') }}</p>
            </header>
            <div class="supplement-grid">
                @foreach ($products as $slug => $product)
                    @php
                        $name = $copy('supplement.product_'.$slug);
                        $pack = $product['size'] ? __('supplement.size_'.$product['size']) : null;
                        $productName = $pack ? $name.' ('.$pack.')' : $name;
                    @endphp
                    <article class="scard supplement-card" id="{{ $slug }}" aria-labelledby="product-{{ $slug }}">
                        <div class="supplement-card-image">
                            <img src="{{ asset('images/supplements/'.$slug.'.webp') }}" width="500" height="500" loading="lazy" decoding="async" alt="">
                        </div>
                        <div class="supplement-card-body">
                            <div class="supplement-card-info">
                                <div>
                                    <h3 id="product-{{ $slug }}">{{ $name }}</h3>
                                    @if ($pack)<p>{{ $pack }}</p>@endif
                                </div>
                                <strong class="supplement-price">৳{{ $formatPrice($product['price']) }}</strong>
                            </div>
                            <a class="btn btn-primary" href="{{ $orderUrl(__('supplement.order_message', ['product' => $productName])) }}"
                               target="_blank" rel="noopener noreferrer" aria-label="{{ __('supplement.order_label', ['product' => $productName]) }}">
                                @include('pages.wa-icon') {{ $copy('supplement.order') }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="supplement-order">
        <div class="wrap supplement-order-layout">
            <div>
                <h2>{{ $copy('supplement.how_to_order') }}</h2>
                <ol>
                    @foreach (['choose', 'send', 'confirm'] as $step)
                        <li>{{ $copy('supplement.step_'.$step) }}</li>
                    @endforeach
                </ol>
            </div>
            <div class="supplement-note">
                <h3>{{ $copy('supplement.before_order') }}</h3>
                <p>{{ $copy('supplement.note') }}</p>
                <p>{{ $copy('supplement.illustrations') }}</p>
            </div>
        </div>
    </section>
</div>
@endsection
