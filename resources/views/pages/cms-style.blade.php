@php
    $appearance = $appearance ?? $cmsSnapshot['regions'][$slot] ?? [];
    $style = \App\Services\CmsContent::style($appearance, $baseStyle ?? '');
@endphp
@if ($style !== '') style="{{ $style }}" @endif
@foreach (['background', 'text', 'accent', 'background_image'] as $field)
    @if (! empty($appearance[$field])) data-cms-{{ str_replace('_', '-', $field) }} @endif
@endforeach
