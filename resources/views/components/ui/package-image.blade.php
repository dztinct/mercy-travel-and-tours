@props(['package', 'loading' => 'lazy'])
@php($image = \App\Support\HolidayPackageImages::publicImage($package->cover_image, $package->getTranslation('cover_image_alt', app()->getLocale(), false)))
<div {{ $attributes->class(['aspect-[4/3] overflow-hidden bg-brand-soft']) }}>
    @if ($image)
        <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" width="{{ $image['width'] }}" height="{{ $image['height'] }}"
             class="h-full w-full object-cover" loading="{{ $loading }}" decoding="async" @if ($loading === 'eager') fetchpriority="high" @endif>
    @else
        <div role="img" aria-label="{{ __('common.image_unavailable') }}" class="flex h-full flex-col items-center justify-center gap-3 px-6 text-center text-brand-muted" data-package-image-fallback>
            <x-heroicon-o-photo class="size-12" aria-hidden="true" /><p class="text-xs">{{ __('common.image_unavailable') }}</p>
        </div>
    @endif
</div>
