@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'image' => null,
    'url' => null,
    'type' => 'website',
    'price' => null,
    'currency' => 'EGP',
    'availability' => null,
    'brand' => null,
    'model' => null,
    'year' => null,
    'mileage' => null,
    'fuel_type' => null,
    'transmission' => null,
    'condition' => null,
    'published_time' => null,
    'expires_time' => null,
    'structured_data' => null,
    'breadcrumbs' => null
])

@php
    $siteName = __('navigation.site_name');
    $siteUrl = config('app.url');
    $locale = app()->getLocale();
    $alternateLocale = $locale === 'ar' ? 'en' : 'ar';
    
    // Default values
    $title = $title ?: $siteName;
    $description = $description ?: "Egypt's premier used car marketplace with quality inspection and warranty";
    $image = $image ?: asset('images/logo.png');
    $url = $url ?: request()->url();
    
    // Ensure absolute URLs
    if ($image && !str_starts_with($image, 'http')) {
        $image = asset($image);
    }
    if ($url && !str_starts_with($url, 'http')) {
        $url = url($url);
    }
@endphp

<!-- Primary Meta Tags -->
<title>{{ $title }}</title>
<meta name="title" content="{{ $title }}">
<meta name="description" content="{{ $description }}">
@if($keywords)
<meta name="keywords" content="{{ $keywords }}">
@endif
<meta name="author" content="{{ $siteName }}">
<meta name="robots" content="index, follow">
<meta name="language" content="{{ $locale }}">
<meta name="revisit-after" content="7 days">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ $locale === 'ar' ? 'ar_EG' : 'en_US' }}">
<meta property="og:locale:alternate" content="{{ $alternateLocale === 'ar' ? 'ar_EG' : 'en_US' }}">

@if($type === 'product' && $price)
<meta property="product:price:amount" content="{{ $price }}">
<meta property="product:price:currency" content="{{ $currency }}">
@if($availability)
<meta property="product:availability" content="{{ $availability }}">
@endif
@if($brand)
<meta property="product:brand" content="{{ $brand }}">
@endif
@if($model)
<meta property="product:model" content="{{ $model }}">
@endif
@if($year)
<meta property="product:year" content="{{ $year }}">
@endif
@endif

@if($type === 'article')
@if($published_time)
<meta property="article:published_time" content="{{ $published_time }}">
@endif
@if($expires_time)
<meta property="article:expiration_time" content="{{ $expires_time }}">
@endif
@endif

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ $url }}">
<meta property="twitter:title" content="{{ $title }}">
<meta property="twitter:description" content="{{ $description }}">
<meta property="twitter:image" content="{{ $image }}">
<meta property="twitter:site" content="@souqelsyarat">

<!-- Additional Meta Tags -->
<meta name="theme-color" content="#E26A18">
<meta name="msapplication-TileColor" content="#E26A18">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="{{ $siteName }}">

<!-- Canonical URL -->
<link rel="canonical" href="{{ $url }}">

<!-- Alternate Language Versions -->
<link rel="alternate" hreflang="{{ $locale }}" href="{{ $url }}">
<link rel="alternate" hreflang="{{ $alternateLocale }}" href="{{ route('lang.switch', ['locale' => $alternateLocale]) }}?redirect={{ urlencode($url) }}">
<link rel="alternate" hreflang="x-default" href="{{ $url }}">

<!-- Structured Data -->
@if($structured_data)
<script type="application/ld+json">
{!! json_encode($structured_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endif

@if($breadcrumbs)
<script type="application/ld+json">
{!! json_encode($breadcrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endif

<!-- Additional Car-Specific Meta Tags -->
@if($mileage)
<meta name="vehicle:mileage" content="{{ $mileage }}">
@endif
@if($fuel_type)
<meta name="vehicle:fuel_type" content="{{ $fuel_type }}">
@endif
@if($transmission)
<meta name="vehicle:transmission" content="{{ $transmission }}">
@endif
@if($condition)
<meta name="vehicle:condition" content="{{ $condition }}">
@endif
