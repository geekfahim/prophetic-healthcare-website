@extends('layouts.app')
@section('title', config('prophetic.name'))

@section('content')
<section class="page-head">
    <div class="wrap">
        <h1>যোগাযোগ করুন</h1>
    </div>
</section>

<section class="section">
    <div class="wrap contact">
        <form method="POST" action="{{ route('inquiry.store') }}" class="form" novalidate>
            @csrf
            @if (session('ok')) <p class="flash ok" role="status">{{ session('ok') }}</p> @endif
            @if ($errors->any())
                <div class="flash err" role="alert">
                    <b>ফর্মটি পাঠানো যায়নি:</b>
                    <ul>@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
                </div>
            @endif

            <label>নাম <input name="name" value="{{ old('name') }}" required autocomplete="name"></label>
            <label>মোবাইল নম্বর <input name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel"></label>
            <label>সেবা
                <select name="service">
                    <option value="">নির্বাচন করুন</option>
                    @foreach (['হিজামা', 'রুকইয়াহ', 'ম্যাসাজ থেরাপি', 'সাপ্লিমেন্ট', 'অন্যান্য'] as $s)
                        <option @selected(old('service') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </label>
            <label>আপনার সমস্যা <textarea name="message" rows="5">{{ old('message') }}</textarea></label>
            <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
            <button class="btn btn-gold" type="submit">অনুরোধ পাঠান</button>
        </form>

        @if (config('prophetic.email'))
            <aside class="info">
                <h3>ইমেইল</h3>
                <p><a href="mailto:{{ config('prophetic.email') }}">{{ config('prophetic.email') }}</a></p>
            </aside>
        @endif
    </div>
</section>
@endsection
