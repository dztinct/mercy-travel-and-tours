@props(['context', 'title', 'description', 'image' => null])
@php
    $parameters = \App\Support\Seo::parameters($context);
    $canonical = \App\Support\LocalizedRoute::absoluteUrl($context['name'], $parameters);
    $image ??= \App\Support\Seo::sharingImage();
    $locales = ['en' => 'en_GB', 'de' => 'de_DE'];
@endphp
<link rel="canonical" href="{{ $canonical }}">
@foreach (\App\Support\LocalizedRoute::LOCALES as $locale => $label)
    <link rel="alternate" hreflang="{{ $locale }}" href="{{ \App\Support\LocalizedRoute::absoluteUrl($context['name'], $parameters, $locale) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ \App\Support\LocalizedRoute::absoluteUrl($context['name'], $parameters, 'en') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('mercy-travel.name') }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="{{ $locales[app()->getLocale()] }}">
<meta property="og:locale:alternate" content="{{ $locales[app()->getLocale() === 'en' ? 'de' : 'en'] }}">
<meta property="og:image" content="{{ $image['url'] }}">
<meta property="og:image:width" content="{{ $image['width'] }}">
<meta property="og:image:height" content="{{ $image['height'] }}">
<meta property="og:image:type" content="{{ $image['type'] }}">
<meta property="og:image:alt" content="{{ $image['alt'] }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image['url'] }}">
<meta name="twitter:image:alt" content="{{ $image['alt'] }}">
@if ($context['name'] === 'home')
    <script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::organization()) !!}</script>
@endif
