@extends('layouts.public')

@section('content')
    <x-ui.page-hero :heading="__('about.heading')" :description="__('about.intro')" :eyebrow="__('home.hero.eyebrow')" data-about-section="hero">
        <x-ui.button href="#meet-mercy" variant="inverse" :arrow="true">{{ __('about.founder.heading') }}</x-ui.button>
    </x-ui.page-hero>

    <section class="section-space" data-about-section="introduction">
        <x-ui.container>
            <x-ui.breadcrumb :items="[['label' => __('navigation.about')]]" class="mb-10" />
            <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
                <div class="min-w-0">
                    <x-ui.section-heading :heading="__('home.introduction.heading')" :description="__('about.company')" />
                    <x-ui.button :href="\App\Support\LocalizedRoute::url('enquiry')" variant="outline" class="mt-8" :arrow="true">{{ __('about.cta') }}</x-ui.button>
                </div>
                @php($bremenPhoto = config('public-assets.images.bremen'))
                @if (is_array($bremenPhoto) && is_file(public_path($bremenPhoto['src'])))
                    <figure class="surface-card">
                        <div class="aspect-video"><x-ui.picture image="bremen" sizes="(min-width: 80rem) 576px, (min-width: 64rem) 50vw, 100vw" /></div>
                        <figcaption class="px-6 py-5 text-sm leading-7 text-brand-muted">{{ __('about.city_caption') }}</figcaption>
                    </figure>
                @endif
            </div>
        </x-ui.container>
    </section>

    <section id="meet-mercy" tabindex="-1" aria-labelledby="founder-heading" class="section-space bg-brand-soft" data-about-section="founder">
        <x-ui.container>
            <h2 id="founder-heading" class="section-title mb-10">{{ __('about.founder.heading') }}</h2>
            <div class="grid items-start gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
                <x-ui.founder-identity />
                <div class="min-w-0 max-w-prose space-y-6 text-base leading-8 text-brand-muted" data-founder-biography>
                    @foreach (__('about.founder.paragraphs') as $paragraph)
                        <p @class(['font-semibold text-brand-navy' => $loop->last])>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </x-ui.container>
    </section>

    <x-ui.container class="grid gap-10 py-section md:grid-cols-2 md:gap-14">
        @foreach (['mission' => 'heroicon-o-globe-alt', 'vision' => 'heroicon-o-eye'] as $section => $icon)
            <section class="min-w-0 border-t-2 border-brand-gold pt-8" data-about-section="{{ $section }}">
                <x-dynamic-component :component="$icon" class="mb-6 size-9 text-brand-navy" aria-hidden="true" />
                <x-ui.section-heading :heading="__('about.'.$section.'.heading')" :description="__('about.'.$section.'.description')" />
            </section>
        @endforeach
    </x-ui.container>

    <section class="section-space bg-brand-soft" data-about-section="values">
        <x-ui.container>
            <x-ui.section-heading :heading="__('about.values.heading')" />
            <ul role="list" class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (__('about.values.items') as $value)
                    <li class="surface-card min-w-0 p-6 sm:p-8">
                        <span class="mb-6 block h-0.5 w-10 bg-brand-gold" aria-hidden="true"></span>
                        <h3 class="text-2xl leading-tight">{{ $value['title'] }}</h3>
                        <p class="mt-4 text-sm leading-7 text-brand-muted">{{ $value['description'] }}</p>
                    </li>
                @endforeach
            </ul>
        </x-ui.container>
    </section>

    <section class="section-space" data-about-section="services">
        <x-ui.container>
            <x-ui.section-heading :heading="__('home.services.heading')" :description="__('home.services.description')" />
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (array_keys(__('services.items')) as $service)
                    <x-ui.service-card :service="$service" :image="config('public-assets.service_images.'.$service)" />
                @endforeach
            </div>
            <x-ui.button :href="\App\Support\LocalizedRoute::url('services')" variant="outline" class="mt-10" :arrow="true">{{ __('home.services.cta') }}</x-ui.button>
        </x-ui.container>
    </section>

    <x-ui.container class="pb-section">
        <x-sections.cta-banner image="mediterranean-coast" data-about-section="final-cta" />
    </x-ui.container>
@endsection
