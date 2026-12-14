@props(['service', 'image' => null, 'detailed' => false])
@php
    $content = __('services.items.'.$service);
    $icons = ['flight-bookings' => 'fas-plane', 'hotel-reservations' => 'fas-hotel', 'holiday-packages' => 'fas-suitcase-rolling', 'travel-insurance' => 'heroicon-o-shield-check', 'travel-planning' => 'fas-map-location-dot', 'visa-assistance' => 'fas-passport'];
@endphp
@if (is_array($content) && isset($icons[$service]))
    @if ($detailed)
        <article {{ $attributes->class(['surface-card grid min-w-0 lg:grid-cols-[0.9fr_1.1fr]']) }} aria-labelledby="{{ $service }}-heading" tabindex="-1">
            <div class="on-dark relative isolate flex min-h-56 flex-col justify-center overflow-hidden bg-brand-navy p-6 text-white sm:p-10 lg:p-12">
                @if ($image)
                    <div class="absolute inset-0 -z-20"><x-ui.picture :image="$image" sizes="(min-width: 80rem) 520px, (min-width: 64rem) 45vw, 100vw" /></div>
                    <div class="photo-overlay absolute inset-0 -z-10" aria-hidden="true"></div>
                @endif
                <span class="mb-6 inline-flex size-14 items-center justify-center rounded-2xl border border-white/40"><x-dynamic-component :component="$icons[$service]" class="size-7" aria-hidden="true" /></span>
                <h2 id="{{ $service }}-heading" class="text-3xl leading-tight text-white sm:text-4xl">{{ $content['title'] }}</h2>
                @if ($image)<p class="mt-6 text-xs leading-6 text-white">{{ __('common.illustrative_image') }}</p>@endif
            </div>
            <div class="flex min-w-0 flex-col p-6 sm:p-10 lg:p-12">
                <p class="text-base leading-8 text-brand-muted">{{ $content['description'] }}</p>
                <h3 class="mt-6 font-sans text-sm font-semibold">{{ __('services.benefits') }}</h3>
                <ul role="list" class="mt-4 grid gap-3 text-sm leading-7 text-brand-muted">
                    @foreach ($content['highlights'] as $benefit)
                        <li class="flex items-start gap-3"><x-heroicon-o-check class="mt-1.5 size-4 shrink-0 text-brand-navy" aria-hidden="true" /><span>{{ $benefit }}</span></li>
                    @endforeach
                </ul>
                @if (isset($content['notice']))<p class="mt-6 border-l-2 border-brand-navy bg-brand-soft px-4 py-3 text-sm leading-7 text-brand-muted">{{ $content['notice'] }}</p>@endif
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-ui.button :href="\App\Support\LocalizedRoute::url('enquiry', ['service' => $service])" :arrow="true">{{ __('services.enquire') }}</x-ui.button>
                    @if ($service === 'holiday-packages')<x-ui.button :href="\App\Support\LocalizedRoute::url('packages.index')" variant="outline">{{ $content['cta'] }}</x-ui.button>@endif
                </div>
            </div>
        </article>
    @else
    <article {{ $attributes->class(['surface-card flex h-full min-w-0 flex-col']) }}>
        @if ($image)
            <figure>
                <div class="aspect-[4/3] overflow-hidden bg-brand-soft"><x-ui.picture :image="$image" /></div>
                <figcaption class="px-6 pt-4 text-xs leading-6 text-brand-muted sm:px-8">{{ __('common.illustrative_image') }}</figcaption>
            </figure>
        @endif
        <div class="flex flex-1 flex-col items-start p-6 sm:p-8">
            <span class="mb-6 inline-flex size-13 items-center justify-center rounded-2xl bg-brand-soft text-brand-navy"><x-dynamic-component :component="$icons[$service]" class="size-6" aria-hidden="true" /></span>
            <h3 class="text-2xl leading-tight">{{ $content['title'] }}</h3>
            <p class="mt-4 mb-6 text-sm leading-7 text-brand-muted">{{ $content['description'] }}</p>
            <a href="{{ \App\Support\LocalizedRoute::url('enquiry', ['service' => $service]) }}" class="text-link mt-auto inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brand-navy">{{ __('services.enquire') }}<x-heroicon-o-arrow-right class="size-4 shrink-0" aria-hidden="true" /></a>
        </div>
    </article>
    @endif
@endif
