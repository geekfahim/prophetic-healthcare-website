@extends('layouts.frontend')

@section('content')
@include('pages.page-hero', ['title' => $copy('contact.contact_amp_appointments'), 'description' => $copy('contact.fill_in_the_form_and_your_request')])

<section @include('pages.cms-style', ['slot' => 'content'])><div class="wrap contact-grid">
  <div class="info rv">
    <h2>{{ $copy('nav.branches') }}</h2>
    @foreach ($branches as $slug => $branch)
    <div class="row branch-contact">
      <div class="ic">@include('pages.location-icon')</div>
      <div>
        <h4>{{ $copy('nav.'.$slug) }}</h4>
        @include('pages.branch-address')
      </div>
{{--      @if (!empty($branch['map_cid']))
        <iframe
          class="branch-map"
          src="https://www.google.com/maps?cid={{ $branch['map_cid'] }}&amp;hl={{ $locale }}&amp;output=embed"
          title="{{ $copy('contact.map') }} · {{ $copy('nav.'.$slug) }}"
          width="480"
          height="240"
          loading="lazy"
          referrerpolicy="strict-origin-when-cross-origin"
          allowfullscreen
        ></iframe>
      @endif--}}
    </div>
    @endforeach
    <div class="row"><div class="ic" ><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></div><div><h4>{{ $copy('contact.phone') }}</h4><a id="ph" href="tel:{{ $phone }}">{{ $displayPhone }}</a></div></div>
    <div class="row"><div class="ic" ><svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-1 1.2-.4.2-.6.1a8 8 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2.1-.4 0-.5l-.9-2.1c-.2-.5-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.7 3.7 0 0 0-1.1 2.7 6.4 6.4 0 0 0 1.3 3.4 14.6 14.6 0 0 0 5.6 4.9c2.1.9 2.9 1 3.9.8a3.3 3.3 0 0 0 2.2-1.6 2.7 2.7 0 0 0 .2-1.6c-.1-.1-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2z"/></svg></div><div><h4>{{ $copy('ui.wa') }}</h4><a id="waL" href="{{ $whatsapp }}" target="_blank" rel="noopener">{{ $copy('contact.send_a_message') }}</a></div></div>
    <div class="row"><div class="ic" ><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div><div><h4>{{ $copy('contact.opening_hours') }}</h4><p id="hrs">{{ $branches['gazipur']['hours'][$locale] }}</p></div></div>


  </div>
  <form class="book rv" id="bookForm" method="post" data-wa-url="{{ $whatsapp }}">
    <h3>{{ $copy('contact.appointment_form') }}</h3>
    <p>{{ $copy('contact.share_your_details_and_we_will_confirm') }}</p>
    <div class="fld">
      <label for="branch">{{ $copy('contact.branch') }}</label>
      <select id="branch" name="branch" required>
        <option value="">{{ $copy('contact.choose_branch') }}</option>
        @foreach ($branches as $slug => $branch)
          <option @selected(request()->query('branch') === $slug)>{{ $copy('nav.'.$slug) }}</option>
        @endforeach
      </select>
    </div>
    <div class="two">
      <div class="fld"><label for="n">{{ $copy('contact.your_name') }}</label><input id="n" name="name" required></div>
      <div class="fld"><label for="p">{{ $copy('contact.mobile_number') }}</label><input id="p" name="phone" type="tel" required></div>
    </div>
    <div class="two">
      <div class="fld"><label for="s">{{ $copy('contact.service') }}</label>
        <select id="s" name="service">
          @foreach (['ruqyah' => 'contact.shar_i_ruqyah', 'hijama' => 'contact.hijama_cupping', 'massage' => 'contact.massage_therapy', 'acupuncture' => 'service.acupuncture', 'combo' => 'contact.ruqyah_hijama', 'consultation' => 'contact.free_consultation', 'online' => 'contact.online_session'] as $service => $label)
            <option @selected(request()->query('service') === $service)>{{ $copy($label) }}</option>
          @endforeach
        </select></div>
      <div class="fld"><label for="g">{{ $copy('contact.patient') }}</label>
        <select id="g" name="gender"><option>{{ $copy('contact.male') }}</option><option>{{ $copy('contact.female') }}</option><option>{{ $copy('contact.child') }}</option></select></div>
    </div>
    <div class="fld"><label for="d">{{ $copy('contact.preferred_date') }}</label><input id="d" name="date" type="date"></div>
    <div class="fld" id="online"><label for="m">{{ $copy('contact.brief_description_optional') }}</label><textarea id="m" name="msg" rows="4"></textarea></div>
    <p>{{ $copy('ui.screen') }}</p>
    <label class="consent"><input type="checkbox" required> {{ $copy('ui.consent') }}</label>
    <button class="btn btn-wa" type="submit" disabled style="width:100%;justify-content:center"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-1 1.2-.4.2-.6.1a8 8 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2.1-.4 0-.5l-.9-2.1c-.2-.5-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.7 3.7 0 0 0-1.1 2.7 6.4 6.4 0 0 0 1.3 3.4 14.6 14.6 0 0 0 5.6 4.9c2.1.9 2.9 1 3.9.8a3.3 3.3 0 0 0 2.2-1.6 2.7 2.7 0 0 0 .2-1.6c-.1-.1-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2z"/></svg>{{ $copy('contact.send_via_whatsapp') }}</button>
  </form>
</div></section>
@endsection
