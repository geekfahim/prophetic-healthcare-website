@php
    $detailLinks = [
        '#service-overview' => [$page === 'ruqyah' ? 'detail.quran_sunnah' : 'detail.overview', 'check'],
        '#service-options' => ['detail.options', 'list'],
        '#service-process' => ['home.free_consultation', 'chat'],
        '#service-booking' => ['detail.appointment_service', 'calendar'],
    ];
    $processIcons = ['calendar', 'chat', 'list', 'check'];
@endphp

<div class="service-detail">
    @include('pages.page-hero', [
        'title' => $copy($detail['title']),
        'description' => $copy($detail['description']),
        'serviceActions' => true,
    ])

    <div class="wrap service-jump-wrap">
        <nav class="service-jump" aria-label="{{ $copy('detail.contents') }}">
            @foreach ($detailLinks as $url => [$label, $icon])
                <a href="{{ $url }}">@include('pages.button-icon', ['icon' => $icon]) {{ $copy($label) }}</a>
            @endforeach
        </nav>
    </div>

    <section @include('pages.cms-style', ['slot' => 'overview']) id="service-overview" class="service-section">
        <div class="wrap service-overview">
            <div class="service-introduction">
                <div class="eyebrow">{{ $copy($detail['overview'][0]) }}</div>
                <h2>{{ $copy($detail['overview'][1]) }}</h2>
                <p>{{ $copy($detail['overview'][2]) }}</p>
                @if ($page === 'ruqyah')
                    <blockquote class="service-verse">
                        <p lang="ar" dir="rtl" class="ar">وَنُنَزِّلُ مِنَ الْقُرْآنِ مَا هُوَ شِفَاءٌ وَرَحْمَةٌ لِّلْمُؤْمِنِينَ</p>
                        <p>{{ $copy('home.and_we_send_down_of_the_quran') }}</p>
                        <cite>{{ $copy('ui.verse') }}</cite>
                    </blockquote>
                @else
                    <p class="notice">@include('pages.button-icon', ['icon' => 'info']) <span>{{ $copy('prophetic.'.$detail['notice']) }}</span></p>
                @endif
                @if (isset($detail['source']))
                    <a class="service-assessment" href="{{ $detail['source'] }}" target="_blank" rel="noopener noreferrer">{{ $copy('detail.source') }} @include('pages.button-icon', ['icon' => 'arrow'])</a>
                @endif
            </div>
            <aside class="service-summary">
                <h2>{{ $copy($detail['title']) }}</h2>
                <ul>
                    <li><span class="service-step-icon">@include('pages.button-icon', ['icon' => 'calendar'])</span><span><strong>{{ $copy('detail.appointment_service') }}</strong><small>{{ $copy('detail.confirm_timing') }}</small></span></li>
                    <li><span class="service-step-icon">@include('pages.location-icon')</span><span><strong>{{ $copy('detail.branches') }}</strong><small>{{ $copy('ui.dhaka') }} · {{ $copy('ui.gazipur') }}</small></span></li>
                    <li><span class="service-step-icon">@include('pages.button-icon', ['icon' => 'chat'])</span><span><strong>{{ $copy('home.free_consultation') }}</strong><small>{{ $copy('detail.consult_first') }}</small></span></li>
                </ul>
            </aside>
        </div>
        <div class="wrap">
            <div class="service-features">
                <h2>{{ $copy('detail.highlights') }}</h2>
                <ul>
                    @foreach ($detail['highlights'] as $key)
                        <li><span class="service-step-icon">@include('pages.button-icon', ['icon' => $processIcons[$loop->index]])</span><span>{{ $copy($key) }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section @include('pages.cms-style', ['slot' => 'options']) id="service-options" class="service-section service-options">
        <div class="wrap service-options-layout">
            <div>
                <h2>{{ $copy($detail['options']) }}</h2>
                @if ($page === 'ruqyah')
                    <p class="service-options-notice">{{ $copy('prophetic.signs_notice') }}</p>
                @endif
                <div class="service-options-list">
                    @foreach ($detail['cards'] as [$id, $image, $title, $description])
                        <article id="{{ $id }}">
                            <span class="service-option-check">@include('pages.button-icon', ['icon' => 'check'])</span>
                            <div>
                            <h3>{{ $copy($title) }}</h3>
                            <p>{{ $copy($description) }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if ($page === 'ruqyah')
                    <a class="service-assessment" href="{{ route('survey') }}">{{ $copy('survey.open') }} @include('pages.button-icon', ['icon' => 'arrow'])</a>
                @endif
            </div>
            <figure class="service-options-photo">
                <img src="{{ $cmsImage('options', 'photo', 'images/services/'.$detail['cards'][0][1].'.webp')['url'] }}" width="448" height="276" alt="" loading="lazy" decoding="async">
            </figure>
        </div>
    </section>

    <section @include('pages.cms-style', ['slot' => 'process']) id="service-process" class="service-section">
        <div class="wrap">
            <div class="service-section-head">
                <h2>{{ $copy('detail.process') }}</h2>
            </div>
            <ol class="service-process">
                @foreach ($detail['steps'] as [$title, $description])
                    <li>
                        <span class="service-step-icon">@include('pages.button-icon', ['icon' => $processIcons[$loop->index]])</span>
                        <h3>{{ $copy($title) }}</h3>
                        <p>{{ $copy($description) }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section @include('pages.cms-style', ['slot' => 'booking']) class="service-section service-booking" id="service-booking">
        <div class="wrap">
            <div class="service-section-head">
                <h2>{{ $copy('detail.booking') }}</h2>
                <p>{{ $copy('detail.choose_branch') }}</p>
            </div>
            <div class="service-booking-grid">
                @foreach ($branches as $branch => $details)
                    <article class="service-branch-card section-branch-{{ $branch }}">
                        <h3>{{ $copy('nav.'.$branch) }}</h3>
                        <p>@include('pages.location-icon') {{ $details['address'][$locale] }}</p>
                        <p class="service-branch-phone">@include('pages.phone-icon') {{ $displayPhone }}</p>
                        <a class="btn btn-line" href="{{ route('contact', ['branch' => $branch, 'service' => $page]) }}#bookForm">@include('pages.button-icon', ['icon' => 'calendar']) {{ $copy($page.'.book_appointment') }}</a>
                    </article>
                @endforeach
                <article class="service-branch-card service-branch-featured">
                    <h3>{{ $copy('detail.consult_heading') }}</h3>
                    <p>{{ $copy('detail.consult_first') }}</p>
                    <p>{{ $copy('detail.ask_cost') }}</p>
                    <a class="btn btn-mint" href="{{ $whatsapp }}">@include('pages.wa-icon') {{ $copy($page.'.chat_on_whatsapp') }}</a>
                </article>
            </div>
        </div>
    </section>

    <section @include('pages.cms-style', ['slot' => 'faq']) id="service-faq" class="service-section">
        <div class="wrap service-faq">
            <div class="service-section-head">
                <h2>{{ $copy('detail.questions') }}</h2>
            </div>
            <div class="faq">
                @foreach ($detail['questions'] as [$question, $answer])
                    <details @if($loop->first) open @endif>
                        <summary>{{ $copy($question) }}</summary>
                        <div class="ans">{{ $copy($answer) }}</div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section @include('pages.cms-style', ['slot' => 'final']) class="service-section service-final">
        <div class="wrap">
            <div class="cta-band">
                <h2>{{ $copy($detail['cta'][0]) }}</h2>
                <p>{{ $copy($detail['cta'][1]) }}</p>
                <div class="row">
                    <a class="btn btn-mint" href="{{ route('contact', ['service' => $page]) }}#bookForm">@include('pages.button-icon', ['icon' => 'calendar']) {{ $copy($page.'.book_appointment') }}</a>
                    <a class="btn btn-ghost" href="tel:{{ $phone }}">@include('pages.phone-icon') {{ $displayPhone }}</a>
                    <a class="btn btn-ghost" href="{{ $whatsapp }}" target="_blank" rel="noopener">@include('pages.wa-icon') {{ $copy($page.'.chat_on_whatsapp') }}</a>
                </div>
            </div>
        </div>
    </section>
</div>
