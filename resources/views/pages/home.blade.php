@extends('layouts.public')

@section('content')
    <x-ui.page-hero :heading="__('home.hero.heading')" :eyebrow="__('home.hero.eyebrow')" :description="__('home.hero.description')"
                    :large="true" data-home-section="hero">
        <x-ui.button :href="\App\Support\LocalizedRoute::url('enquiry')" :arrow="true">{{ __('home.hero.primary_cta') }}</x-ui.button>
        <x-ui.button :href="\App\Support\LocalizedRoute::url('packages.index')" variant="inverse">{{ __('home.hero.secondary_cta') }}</x-ui.button>
    </x-ui.page-hero>

    <x-sections.trust-strip data-home-section="trust" />

    <section class="section-space" data-home-section="introduction">
        <x-ui.container class="grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <x-ui.section-heading :heading="__('home.introduction.heading')" :description="__('home.introduction.description')" />
                <x-ui.button :href="\App\Support\LocalizedRoute::url('about')" variant="outline" class="mt-8" :arrow="true">{{ __('common.learn_more') }}</x-ui.button>
            </div>
            <figure class="overflow-hidden rounded-card bg-brand-soft">
                <div class="aspect-[4/3]"><x-ui.picture image="swiss-alps" sizes="(min-width: 80rem) 576px, (min-width: 64rem) 50vw, 100vw" /></div>
                <figcaption class="px-5 py-4 text-xs leading-6 text-brand-muted">{{ __('common.illustrative_image') }}</figcaption>
            </figure>
        </x-ui.container>
    </section>

    <section class="section-space bg-brand-soft" data-home-section="services">
        <x-ui.container>
            <x-ui.section-heading :heading="__('home.services.heading')" :description="__('home.services.description')" />
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (array_keys(__('services.items')) as $service)
                    <x-ui.service-card :service="$service" :image="config('public-assets.service_images.'.$service)" />
                @endforeach
            </div>
            <div class="mt-10"><x-ui.button :href="\App\Support\LocalizedRoute::url('services')" variant="outline" :arrow="true">{{ __('home.services.cta') }}</x-ui.button></div>
        </x-ui.container>
    </section>

    <section class="section-space" data-home-section="featured">
        <x-ui.container>
            <x-ui.section-heading :heading="__('home.featured.heading')" :description="$featuredPackages->isNotEmpty() ? __('home.featured.description') : null" />
            @if ($featuredPackages->isNotEmpty())
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-featured-packages>
                    @foreach ($featuredPackages as $package)<x-ui.package-card :package="$package" />@endforeach
                </div>
                <div class="mt-10"><x-ui.button :href="\App\Support\LocalizedRoute::url('packages.index')" variant="outline" :arrow="true">{{ __('home.featured.cta') }}</x-ui.button></div>
            @else
                <x-ui.empty-state :description="__('home.featured.empty')" class="mt-10">
                    <x-ui.button :href="\App\Support\LocalizedRoute::url('contact')" :arrow="true">{{ __('common.contact_us') }}</x-ui.button>
                </x-ui.empty-state>
            @endif
        </x-ui.container>
    </section>

    <section class="section-space bg-brand-soft" data-home-section="inspiration">
        <x-ui.container>
            <x-ui.section-heading :heading="__('home.inspiration.heading')" :description="__('home.inspiration.description')" />
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (['amalfi', 'swiss-alps', 'santorini', 'paris', 'berlin'] as $image)
                    <x-ui.destination-card :image="$image" :name="__('home.inspiration.destinations.'.$loop->index)" />
                @endforeach
            </div>
        </x-ui.container>
    </section>

    <section class="section-space" data-home-section="reasons">
        <x-ui.container class="grid gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">
            <x-ui.section-heading :heading="__('home.reasons.heading')" />
            <ul role="list" class="grid gap-8 sm:grid-cols-2">
                @foreach (__('home.reasons.items') as $reason)
                    <li class="min-w-0 border-t-2 border-brand-gold pt-6">
                        <h3 class="text-2xl leading-tight">{{ $reason['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-brand-muted">{{ $reason['description'] }}</p>
                    </li>
                @endforeach
            </ul>
        </x-ui.container>
    </section>

    <section class="section-space bg-brand-soft" data-home-section="steps">
        <x-ui.container>
            <x-ui.section-heading :heading="__('home.steps.heading')" />
            <ol role="list" class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (__('home.steps.items') as $step)
                    <li class="min-w-0">
                        <span class="mb-5 inline-flex size-12 items-center justify-center rounded-full bg-brand-gold font-semibold text-brand-deep" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="text-2xl leading-tight">{{ $step['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-brand-muted">{{ $step['description'] }}</p>
                    </li>
                @endforeach
            </ol>
        </x-ui.container>
    </section>

    <section class="section-space" data-home-section="founder">
        <x-ui.container class="grid items-center gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">
            @if ($founderPortrait)
                <figure class="overflow-hidden rounded-card bg-brand-soft">
                    <img src="{{ asset($founderPortrait['src']) }}" alt="{{ config('mercy-travel.founder') }}"
                         width="{{ $founderPortrait['width'] }}" height="{{ $founderPortrait['height'] }}" class="aspect-[4/5] w-full object-cover" loading="lazy" decoding="async">
                    <figcaption class="px-6 py-5"><p class="font-semibold">{{ config('mercy-travel.founder') }}</p><p class="mt-1 text-sm text-brand-muted">{{ __('home.founder.role') }}</p></figcaption>
                </figure>
            @else
                <div class="on-dark rounded-card bg-brand-navy p-8 text-white sm:p-12" data-founder-text>
                    <p class="eyebrow text-brand-gold-light">{{ __('home.founder.role') }}</p>
                    <p class="mt-6 font-serif text-3xl leading-tight sm:text-4xl">{{ config('mercy-travel.founder') }}</p>
                    <div class="my-8 h-0.5 w-14 bg-brand-gold" aria-hidden="true"></div>
                    <p class="text-base leading-8">{{ __('about.mission.description') }}</p>
                </div>
            @endif
            <div>
                <x-ui.section-heading :heading="__('home.founder.heading')" :description="__('home.founder.description')" />
                <x-ui.button :href="\App\Support\LocalizedRoute::url('about')" variant="outline" class="mt-8" :arrow="true">{{ __('home.founder.cta') }}</x-ui.button>
            </div>
        </x-ui.container>
    </section>

    <section class="section-space bg-brand-soft" data-home-section="faq">
        <x-ui.container class="grid gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">
            <div>
                <x-ui.section-heading :heading="__('home.faq.heading')" />
                <x-ui.button :href="\App\Support\LocalizedRoute::url('faq')" variant="outline" class="mt-8" :arrow="true">{{ __('home.faq.cta') }}</x-ui.button>
            </div>
            <div class="grid content-start gap-4">
                @foreach (array_slice(__('faq.items'), 0, 3) as $faq)
                    <details class="group rounded-card border border-brand-navy/10 bg-white px-6">
                        <summary class="flex min-h-16 list-none items-center justify-between gap-4 py-5 font-semibold text-brand-navy [&::-webkit-details-marker]:hidden">
                            <span>{{ $faq['question'] }}</span><x-heroicon-o-chevron-down class="size-5 shrink-0 group-open:rotate-180" aria-hidden="true" />
                        </summary>
                        <p class="border-t border-brand-navy/10 py-5 text-sm leading-7 text-brand-muted">{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </x-ui.container>
    </section>

    <x-ui.container class="py-section">
        <x-sections.cta-banner data-home-section="final-cta" />
    </x-ui.container>
@endsection
