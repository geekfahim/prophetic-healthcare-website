@php
    $homeUrl = route('home', ['locale' => $locale]);
    $defaultLocale = config('prophetic.default_locale');
    $orgUrl = route('home', ['locale' => $defaultLocale]);
    $otherBrand = \App\Models\WebsiteSetting::current()['general']['name_'.($locale === 'bn' ? 'en' : 'bn')];
    $org = $orgUrl.'#organization';
    $branchDirectory = route('branches', ['locale' => $defaultLocale]);
    $serviceAreas = array_map(fn ($key) => ['@type' => 'City', 'name' => __('ui.'.$key, [], $locale)], array_keys($branches));
    $detail = config('service-details.'.$page);
    $questions = $page === 'faq' ? config('search-content.faq') : [];
    $heading = $blogPost ? \App\Models\BlogPost::text($article, 'title', $locale)
        : ($customTitle ?: $copy($detail['title'] ?? 'nav.'.$page));
    $website = [
        '@type' => 'WebSite', '@id' => $homeUrl.'#website', 'url' => $homeUrl,
        'name' => $brand, 'alternateName' => $otherBrand, 'inLanguage' => $locale, 'publisher' => ['@id' => $org],
    ];
    $organization = [
        '@type' => 'Organization', '@id' => $org, 'name' => $brand, 'alternateName' => $otherBrand, 'url' => $orgUrl,
        'logo' => empty($siteLayout['logo']) ? asset('frontend/assets/logo.png') : route('media.image', $siteLayout['logo']),
        'telephone' => '+88'.$phone,
        'areaServed' => $serviceAreas,
        'location' => array_map(fn ($key) => ['@id' => $branchDirectory.'#'.$key], array_keys($branches)),
        'sameAs' => array_values(array_filter([$social['facebook'], $social['youtube']])),
    ];
    $graph = [$website, $organization];
    if ($page !== 'home') {
        $crumbs = [[$copy('nav.home'), $homeUrl]];
        if ($blogPost) {
            $crumbs[] = [$copy('nav.blog'), route('blog', ['locale' => $locale])];
        }
        $crumbs[] = [$heading, $canonical];
        $graph[] = [
            '@type' => 'BreadcrumbList', 'itemListElement' => array_map(
                fn ($index, $item) => ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $item[0], 'item' => $item[1]],
                array_keys($crumbs), $crumbs
            ),
        ];
    }
    if ($detail) {
        $graph[] = [
            '@type' => 'Service', '@id' => $canonical.'#service', 'url' => $canonical, 'name' => $heading,
            'description' => $copy($detail['description']), 'provider' => ['@id' => $org], 'areaServed' => $serviceAreas,
        ];
    }
    if ($questions) {
        $graph[] = [
            '@type' => 'FAQPage', '@id' => $canonical.'#faq', 'url' => $canonical, 'inLanguage' => $locale,
            'mainEntity' => array_map(fn ($item) => [
                '@type' => 'Question', 'name' => $copy($item[0]),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $copy($item[1])],
            ], $questions),
        ];
    }
    if ($blogPost) {
        $graph[] = [
            '@type' => 'BlogPosting', '@id' => $canonical.'#article', 'headline' => $heading,
            'description' => \App\Models\BlogPost::text($article, 'excerpt', $locale),
            'url' => $canonical, 'mainEntityOfPage' => $canonical, 'inLanguage' => $locale,
            'image' => $articleImage['url'], 'publisher' => ['@id' => $org],
            'datePublished' => $blogPost->published_at->toAtomString(),
        ];
    }
    if (in_array($page, ['branches', 'contact'], true)) {
        foreach ($branches as $key => $branch) {
            $branchUrl = route('branches', ['locale' => $locale]).'#'.$key;
            $graph[] = [
                '@type' => 'LocalBusiness', '@id' => $branchDirectory.'#'.$key, 'url' => $branchUrl,
                'name' => $branch['name'][$locale], 'parentOrganization' => ['@id' => $org],
                'address' => ['@type' => 'PostalAddress', 'streetAddress' => $branch['address'][$locale], 'addressCountry' => 'BD'],
                'telephone' => '+88'.$phone, 'hasMap' => $branch['map_url'],
            ];
        }
    }
    $document = ['@context' => 'https://schema.org', '@graph' => $graph];
@endphp
<script type="application/ld+json">@json($document, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
