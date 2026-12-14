@php
    // Only configure this path after the genuine client's portrait is supplied and credited.
    $path = config('public-assets.founder_portrait');
    $portrait = null;
    if (is_string($path) && preg_match('~\Aimages/about/[a-zA-Z0-9_-]+\.(webp|jpg|jpeg|png)\z~', $path) && is_file(public_path($path))) {
        $dimensions = @getimagesize(public_path($path));
        if ($dimensions && in_array($dimensions['mime'], ['image/webp', 'image/jpeg', 'image/png'], true)) {
            $portrait = ['src' => $path, 'width' => $dimensions[0], 'height' => $dimensions[1]];
        }
    }
@endphp
<div {{ $attributes->class(['on-dark overflow-hidden rounded-card bg-brand-navy text-white']) }} @if (! $portrait) data-founder-text @endif>
    @if ($portrait)
        <img src="{{ asset($portrait['src']) }}" alt="{{ config('mercy-travel.founder') }}" width="{{ $portrait['width'] }}" height="{{ $portrait['height'] }}"
             class="aspect-[4/5] w-full object-cover" loading="lazy" decoding="async">
    @endif
    <div class="p-8 sm:p-10">
        <p class="eyebrow text-brand-gold-light">{{ __('home.founder.role') }}</p>
        <p class="mt-5 font-serif text-3xl leading-tight sm:text-4xl">{{ config('mercy-travel.founder') }}</p>
        <div class="my-7 h-0.5 w-14 bg-brand-gold" aria-hidden="true"></div>
        <p class="flex items-start gap-3 text-sm leading-7"><x-heroicon-o-map-pin class="mt-1 size-5 shrink-0" aria-hidden="true" /><span>{{ config('mercy-travel.location.'.app()->getLocale()) }}</span></p>
    </div>
</div>
