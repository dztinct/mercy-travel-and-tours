@props(['items' => []])
<nav aria-label="{{ __('navigation.breadcrumbs') }}" {{ $attributes }}>
    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-brand-muted sm:text-sm">
        <li><a href="{{ \App\Support\LocalizedRoute::url('home') }}" class="inline-flex min-h-11 items-center hover:underline">{{ __('navigation.home') }}</a></li>
        @foreach ($items as $item)
            <li class="flex min-w-0 items-center gap-2">
                <x-heroicon-o-chevron-right class="size-3 shrink-0" aria-hidden="true" />
                @if (! $loop->last && isset($item['href']))<a href="{{ $item['href'] }}" class="inline-flex min-h-11 items-center hover:underline">{{ $item['label'] }}</a>
                @else<span aria-current="page" class="py-3 break-words">{{ $item['label'] }}</span>@endif
            </li>
        @endforeach
    </ol>
</nav>
@if ($items && \App\Support\LocalizedRoute::current() !== null)
    <script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::breadcrumbs($items)) !!}</script>
@endif
