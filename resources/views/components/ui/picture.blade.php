@props(['image', 'alt' => null, 'loading' => 'lazy', 'sizes' => '(min-width: 64rem) 33vw, (min-width: 40rem) 50vw, 100vw'])
@php($photo = config('public-assets.images.'.$image))
@if ($photo && is_file(public_path($photo['src'])))
    <picture>
        @if (isset($photo['mobile']) && is_file(public_path($photo['mobile']['src'])))
            <source media="(max-width: 47.99rem)" srcset="{{ asset($photo['mobile']['src']) }}" width="{{ $photo['mobile']['width'] }}" height="{{ $photo['mobile']['height'] }}">
        @endif
        <img src="{{ asset($photo['src']) }}"
             @if (isset($photo['small']) && is_file(public_path($photo['small']['src']))) srcset="{{ asset($photo['small']['src']) }} {{ $photo['small']['width'] }}w, {{ asset($photo['src']) }} {{ $photo['width'] }}w" sizes="{{ $sizes }}" @endif
             width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" alt="{{ $alt ?? __($photo['alt']) }}"
             loading="{{ $loading }}" decoding="async" @if ($loading === 'eager') fetchpriority="high" @endif
             {{ $attributes->class(['h-full w-full object-cover']) }}>
    </picture>
@else
    <div class="flex h-full min-h-48 flex-col items-center justify-center gap-3 bg-brand-soft px-6 text-center text-brand-muted">
        <x-heroicon-o-photo class="size-8" aria-hidden="true" /><p class="text-xs">{{ __('common.image_unavailable') }}</p>
    </div>
@endif
