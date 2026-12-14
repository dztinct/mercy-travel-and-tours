@extends('layouts.public')

@section('content')
    <x-ui.page-hero :heading="__('services.heading')" :description="__('services.intro')" :eyebrow="__('footer.services')" image="mediterranean-coast" data-services-section="hero">
        <x-ui.button :href="\App\Support\LocalizedRoute::url('enquiry', ['service' => 'general'])" :arrow="true">{{ __('navigation.plan_trip') }}</x-ui.button>
        <x-ui.button href="#travel-services" variant="inverse">{{ __('home.services.cta') }}</x-ui.button>
    </x-ui.page-hero>

    <section class="section-space" data-services-section="introduction">
        <x-ui.container>
            <x-ui.breadcrumb :items="[['label' => __('navigation.services')]]" class="mb-8" />
            <x-ui.section-heading :heading="__('home.services.heading')" :description="__('home.services.description')" />
            <nav aria-label="{{ __('footer.services') }}" class="mt-8 flex flex-wrap gap-3">
                @foreach (__('services.items') as $id => $service)
                    <a href="#{{ $id }}" class="inline-flex min-h-11 max-w-full items-center rounded-full border border-brand-navy/20 px-4 py-2 text-sm font-medium text-brand-navy hover:bg-brand-soft">{{ $service['title'] }}</a>
                @endforeach
            </nav>
        </x-ui.container>
    </section>

    <section id="travel-services" tabindex="-1" class="section-space bg-brand-soft" aria-label="{{ __('footer.services') }}" data-services-section="catalogue">
        <x-ui.container class="grid gap-8">
            @foreach (array_keys(__('services.items')) as $service)
                <x-ui.service-card :service="$service" :detailed="true" :image="config('public-assets.service_images.'.$service)" :id="$service" class="scroll-mt-6" />
            @endforeach
        </x-ui.container>
    </section>

    <section class="section-space" data-services-section="process">
        <x-ui.container>
            <x-ui.section-heading :heading="__('services.process.heading')" :description="__('services.process.description')" />
            <ol role="list" class="mt-10 grid gap-8 md:grid-cols-3">
                @foreach (__('services.process.steps') as $step)
                    <li class="min-w-0 border-t border-brand-navy/15 pt-6">
                        <span class="mb-5 inline-flex size-12 items-center justify-center rounded-full bg-brand-gold font-semibold text-brand-deep" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="text-2xl leading-tight">{{ $step['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-brand-muted">{{ $step['description'] }}</p>
                    </li>
                @endforeach
            </ol>
        </x-ui.container>
    </section>

    <x-ui.container class="pb-section">
        <x-sections.cta-banner :heading="__('services.closing.heading')" :description="__('services.closing.description')" data-services-section="final-cta" />
    </x-ui.container>
@endsection
