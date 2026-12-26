@extends('admin.layout')

@section('title', __('supplement_admin.title'))

@section('content')
<div class="container-xl py-4 py-md-5">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <h1 class="mb-0">{{ __('supplement_admin.title') }}</h1>
        @if ($products !== null)
            <a class="btn btn-primary" href="{{ route('admin.supplements.create') }}"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>{{ __('supplement_admin.add') }}</a>
        @endif
    </div>
    @if ($products === null)
        <p class="alert alert-warning" role="status">{{ __('cms.pending') }}</p>
    @else
        <div class="list-group mb-3">
            @forelse ($products as $product)
                @php($imageUrl = $product->imageUrl())
                <div class="list-group-item d-flex align-items-center gap-3 py-3">
                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" width="56" height="56" class="rounded object-fit-cover flex-shrink-0" loading="lazy" alt="">
                    @endif
                    <div class="flex-grow-1 text-break">
                        <div class="fw-semibold">{{ $product->{'name_'.app()->getLocale()} }}</div>
                        <div class="small text-body-secondary">৳{{ number_format($product->price) }}</div>
                    </div>
                    <a class="btn btn-outline-primary btn-sm flex-shrink-0" href="{{ route('admin.supplements.edit', $product) }}">
                        <i class="bi bi-pencil me-1" aria-hidden="true"></i>{{ __('supplement_admin.edit') }}
                    </a>
                </div>
            @empty
                <p class="list-group-item text-body-secondary mb-0">{{ __('supplement_admin.empty') }}</p>
            @endforelse
        </div>
        {{ $products->links('pagination::bootstrap-5') }}
    @endif
</div>
@endsection
