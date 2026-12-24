@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="wrap">
        <h1>{{ config('prophetic.name_bn') }}</h1>
        <p class="sub">{{ config('prophetic.name') }}</p>
        <div class="actions">
            <a class="btn btn-gold" href="{{ route('contact') }}">যোগাযোগ করুন</a>
        </div>
    </div>
</section>
@endsection
