@extends('layouts.frontend')

@section('content')
    @include('pages.service-detail', ['detail' => config('service-details.'.$page)])
@endsection
