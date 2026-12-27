@extends('layouts.frontend')

@php
    $formatPrice = fn (int $price) => $locale === 'bn'
        ? strtr(number_format($price), array_combine(range(0, 9), mb_str_split('০১২৩৪৫৬৭৮৯')))
        : number_format($price);
    $orderUrl = fn (string $message) => $whatsapp.'?'.http_build_query(['text' => $message], '', '&', PHP_QUERY_RFC3986);
@endphp

@section('page-hero-actions')
    <div class="service-hero-actions">
        <a class="btn btn-mint" href="#supplement-products">@include('pages.button-icon', ['icon' => 'down']) {{ $copy('supplement.browse') }}</a>
        <a class="btn btn-ghost" href="{{ $orderUrl($copy('supplement.general_message')) }}" target="_blank" rel="noopener noreferrer">@include('pages.wa-icon') {{ $copy('supplement.ask') }}</a>
    </div>
@endsection

@section('content')
<div class="supplement-page">
    @include('pages.page-hero', ['title' => $copy('supplement.title'), 'description' => $copy('meta.supplements'), 'heroPhoto' => 'images/services/supplements.webp'])

    <section @include('pages.cms-style', ['slot' => 'products']) class="supplement-catalog" id="supplement-products" aria-labelledby="supplement-catalog-heading">
        <div class="wrap">
            <header class="supplement-catalog-heading">
                <h2 id="supplement-catalog-heading">{{ $copy('supplement.products') }}</h2>
                <p>{{ $copy('supplement.price_note') }}</p>
            </header>
            <div class="supplement-grid">
                @foreach ($supplements as $product)
                    @php
                        $slug = $product->slug;
                        $name = $product->{'name_'.$locale};
                        $pack = $product->{'size_'.$locale};
                        $imageUrl = $product->imageUrl();
                        $productName = $pack ? $name.' ('.$pack.')' : $name;
                    @endphp
                    <article class="scard supplement-card" id="{{ $slug }}" aria-labelledby="product-{{ $slug }}">
                        @if ($imageUrl)
                            <div class="supplement-card-image">
                                <img src="{{ $imageUrl }}" width="500" height="400" loading="lazy" decoding="async" alt="">
                            </div>
                        @endif
                        <div class="supplement-card-body">
                            <div class="supplement-card-info">
                                <div>
                                    <h3 id="product-{{ $slug }}">{{ $name }}</h3>
                                    @if ($pack)<p>{{ $pack }}</p>@endif
                                </div>
                                <strong class="supplement-price">৳{{ $formatPrice($product->price) }}</strong>
                            </div>
                            @if ($product->{'description_'.$locale})
                                <p>{{ $product->{'description_'.$locale} }}</p>
                            @endif
                            <a class="btn btn-primary" href="{{ $orderUrl($copy('supplement.order_message', ['product' => $productName])) }}"
                               target="_blank" rel="noopener noreferrer" aria-label="{{ $copy('supplement.order_label', ['product' => $productName]) }}">
                                @include('pages.wa-icon') {{ $copy('supplement.order') }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section @include('pages.cms-style', ['slot' => 'ordering']) class="supplement-order">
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
