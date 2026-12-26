@extends('admin.layout')

@section('title', __($product->exists ? 'supplement_admin.edit' : 'supplement_admin.add'))

@section('content')
<div class="container-xl py-4 py-md-5">
    <a class="d-inline-block mb-3" href="{{ route('admin.supplements.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('supplement_admin.title') }}</a>
    <h1 class="mb-4">{{ __($product->exists ? 'supplement_admin.edit' : 'supplement_admin.add') }}</h1>
    @if (session('status'))<p class="alert alert-success" role="status">{{ session('status') }}</p>@endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert"><ul class="mb-0">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul></div>
    @endif

    <form method="post" enctype="multipart/form-data" class="bg-white border rounded-3 p-3 p-md-4"
          action="{{ $product->exists ? route('admin.supplements.update', $product) : route('admin.supplements.store') }}">
        @csrf
        @if ($product->exists)@method('PUT')@endif
        <div class="row g-4 mb-3">
            @foreach (['bn' => 'বাংলা', 'en' => 'English'] as $locale => $language)
                <fieldset class="col-md-6">
                    <legend class="h5 mb-3" lang="{{ $locale }}">{{ $language }}</legend>
                    <label class="d-block mb-3">
                        <span class="form-label d-block">{{ __('supplement_admin.name') }}</span>
                        <input lang="{{ $locale }}" name="name_{{ $locale }}" class="form-control" maxlength="160" required value="{{ old('name_'.$locale, $product->{'name_'.$locale}) }}">
                    </label>
                    <label class="d-block mb-3">
                        <span class="form-label d-block">{{ __('supplement_admin.size') }}</span>
                        <input lang="{{ $locale }}" name="size_{{ $locale }}" class="form-control" maxlength="120" value="{{ old('size_'.$locale, $product->{'size_'.$locale}) }}">
                    </label>
                    <label class="d-block">
                        <span class="form-label d-block">{{ __('supplement_admin.description') }}</span>
                        <textarea lang="{{ $locale }}" name="description_{{ $locale }}" class="form-control" rows="3" maxlength="1000">{{ old('description_'.$locale, $product->{'description_'.$locale}) }}</textarea>
                    </label>
                </fieldset>
            @endforeach
        </div>
        <div class="border-top pt-3 mb-4 row g-3">
            <label class="col-md-4">
                <span class="form-label d-block">{{ __('supplement_admin.price') }}</span>
                <input name="price" class="form-control" type="number" min="0" max="9999999" step="1" required value="{{ old('price', $product->price) }}">
            </label>
            @php($imageUrl = $product->imageUrl())
            <div class="col-md-8">
                @if ($imageUrl)
                    <img src="{{ $imageUrl }}" width="120" height="96" class="rounded object-fit-cover float-sm-end ms-sm-3 mb-2" alt="{{ $product->{'name_'.app()->getLocale()} }}">
                @endif
                <label for="supplement-image" class="form-label">{{ __($imageUrl ? 'supplement_admin.replace_image' : 'supplement_admin.image') }}</label>
                <input id="supplement-image" name="image" class="form-control" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="supplement-image-limit" @required(! $imageUrl)>
                <div id="supplement-image-limit" class="form-text">{{ __('media.limit') }}</div>
            </div>
        </div>
        <button class="btn btn-primary" type="submit">{{ __('supplement_admin.save') }}</button>
    </form>
</div>
@endsection
