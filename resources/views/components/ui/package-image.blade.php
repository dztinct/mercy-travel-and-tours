@props(['package', 'loading' => 'lazy'])
@php
    $image = \App\Support\HolidayPackageImages::publicImage($package->cover_image, $package->getTranslation('cover_image_alt', app()->getLocale(), false));
    $placeholder = config('public-assets.images.package-placeholder');
@endphp
<div {{ $attributes->class(['aspect-[4/3] overflow-hidden bg-brand-soft']) }}>
    @if ($image)
        <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" width="{{ $image['width'] }}" height="{{ $image['height'] }}"
             class="h-full w-full object-cover" loading="{{ $loading }}" decoding="async" @if ($loading === 'eager') fetchpriority="high" @endif>
    @elseif (is_array($placeholder) && is_file(public_path($placeholder['src'])))
        <div class="relative h-full" data-package-image-fallback>
            <x-ui.picture image="package-placeholder" :loading="$loading" />
            <p class="absolute inset-x-0 bottom-0 bg-brand-deep/90 p-3 text-xs leading-6 text-white">{{ __('common.package_image_placeholder') }}</p>
        </div>
    @else
        <div role="img" aria-label="{{ __('common.image_unavailable') }}" class="flex h-full flex-col items-center justify-center gap-3 px-6 text-center text-brand-muted" data-package-image-fallback>
            <x-heroicon-o-photo class="size-12" aria-hidden="true" /><p class="text-xs">{{ __('common.image_unavailable') }}</p>
        </div>
    @endif
</div>
