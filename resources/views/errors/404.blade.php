@php
    $locale = request()->is('de', 'de/*') ? 'de' : 'en';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ __('common.not_found', [], $locale) }} – {{ config('mercy-travel.name') }}</title>
</head>
<body>
    <main>
        <h1>{{ __('common.not_found', [], $locale) }}</h1>
        <p>{{ __('common.not_found_description', [], $locale) }}</p>
        <a href="{{ \App\Support\LocalizedRoute::url('home', [], $locale) }}">{{ __('navigation.home', [], $locale) }}</a>
    </main>
</body>
</html>
