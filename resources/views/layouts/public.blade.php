<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#08264A">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ \App\Support\Seo::title($title ?? config('mercy-travel.name')) }}</title>
    <meta name="description" content="{{ $description ?? __('seo.home.description') }}">
    <meta name="robots" content="{{ $robots ?? \App\Support\Seo::robots() }}">
    <x-seo.meta :context="$context" :title="\App\Support\Seo::title($title ?? config('mercy-travel.name'))" :description="$description ?? __('seo.home.description')" :image="$sharingImage ?? null" />
    <link rel="preload" href="{{ Vite::asset('public/fonts/inter/inter-latin-variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ Vite::asset('public/fonts/playfair-display/playfair-display-latin-variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite('resources/css/app.css')
    @livewireStyles
    @stack('head')

    {{-- FAVICON --}}
    <link rel="icon" type="image/vnd.microsoft.icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/brand/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/brand/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/brand/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('images/brand/site.webmanifest') }}">
</head>
<body class="public-site flex min-h-dvh flex-col">
    <a href="#main-content" class="skip-link">{{ __('common.skip_to_content') }}</a>
    <x-layout.header />
    <main id="main-content" tabindex="-1" class="flex-1">
        @yield('content')
    </main>
    <x-layout.footer />
    @livewireScriptConfig
    @vite('resources/js/app.js')
    @stack('scripts')
</body>
</html>
