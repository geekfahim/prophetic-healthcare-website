@php
    $title = $seo->title ?? ($customTitle !== '' ? $customTitle.' — '.$brand : $seo->defaultTitle());
    $description = $seo->description ?? ($customTitle !== ''
        ? (\App\Services\CmsContent::searchDescription($cmsSnapshot, $locale) ?: $customTitle)
        : $seo->defaultDescription());
    $ogTitle = $seo->og_title ?? $title;
    $ogDescription = $seo->og_description ?? $description;
    $image = $articleImage ?? $seo->shareImage() ?? $seo->fallbackImage();
@endphp
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $indexable ? 'index,follow,max-snippet:-1,max-image-preview:large' : 'noindex,follow' }}">
<meta property="og:locale" content="{{ $locale === 'bn' ? 'bn_BD' : 'en_US' }}">
@foreach (array_diff_key($alternates, [$locale => true]) as $language => $href)
<meta property="og:locale:alternate" content="{{ $language === 'bn' ? 'bn_BD' : 'en_US' }}">
@endforeach
<meta property="og:type" content="{{ empty($blogPost) ? 'website' : 'article' }}">
<meta property="og:site_name" content="{{ $brand }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
@if ($image)
<meta property="og:image" content="{{ $image['url'] }}">
<meta property="og:image:type" content="{{ $image['type'] ?? 'image/jpeg' }}">
<meta property="og:image:alt" content="{{ $image['alt'] }}">
<meta name="twitter:image" content="{{ $image['url'] }}">
<meta name="twitter:image:alt" content="{{ $image['alt'] }}">
@endif
<meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $seo->twitter_title ?? $ogTitle }}">
<meta name="twitter:description" content="{{ $seo->twitter_description ?? $ogDescription }}">
