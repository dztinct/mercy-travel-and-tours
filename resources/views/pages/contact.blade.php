@extends('layouts.public')

@section('content')
    <x-ui.page-hero :heading="__('contact.heading')" :eyebrow="__('navigation.contact')" data-contact-section="hero">
        <x-ui.button :href="\App\Support\LocalizedRoute::url('enquiry')" :arrow="true">{{ __('contact.labels.plan_trip') }}</x-ui.button>
    </x-ui.page-hero>

    <section class="section-space" data-contact-section="introduction">
        <x-ui.container>
            <x-ui.breadcrumb :items="[['label' => __('navigation.contact')]]" class="mb-8" />
            <x-ui.section-heading :heading="__('footer.contact')" :description="__('contact.intro', ['company' => config('mercy-travel.name')])" />
        </x-ui.container>
    </section>

    <section class="section-space bg-brand-soft" aria-labelledby="contact-details-heading" data-contact-section="details">
        <x-ui.container>
            <h2 id="contact-details-heading" class="sr-only">{{ __('navigation.contact') }}</h2>
            <div class="grid gap-6 md:grid-cols-2" data-contact-phones>
                @foreach (array_merge([config('mercy-travel.phones.primary')], config('mercy-travel.phones.secondary')) as $phone)
                    <x-ui.contact-card :label="$loop->first ? __('contact.labels.primary_phone') : __('contact.labels.secondary_phone', ['number' => $loop->index])"
                                       :value="$phone['display']" :href="\App\Support\ContactLinks::telephone($phone['e164'])" icon="heroicon-o-phone" />
                @endforeach
            </div>
            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <x-ui.contact-card :label="__('contact.labels.email')" :value="config('mercy-travel.email')" :href="'mailto:'.config('mercy-travel.email')" icon="heroicon-o-envelope" data-contact-email />
                <x-ui.contact-card :label="__('contact.labels.location')" :value="config('mercy-travel.location.'.app()->getLocale())" icon="heroicon-o-map-pin" data-contact-location />
            </div>
            @if ($whatsapp = \App\Support\ContactLinks::whatsapp())
                <div class="mt-6" data-contact-whatsapp>
                    <article class="surface-card min-w-0 p-6 sm:p-8">
                        <h3 class="text-xl">{{ __('contact.labels.whatsapp') }}</h3>
                        <x-ui.whatsapp-link class="text-link mt-3 min-h-11 max-w-full break-all text-sm font-medium text-brand-navy" />
                    </article>
                </div>
            @endif
        </x-ui.container>
    </section>

    @if ($socials = \App\Support\ContactLinks::socialProfiles())
        <section class="section-space" data-contact-section="social">
            <x-ui.container>
                <x-ui.section-heading :heading="__('contact.labels.social')" />
                <div class="mt-8 grid gap-6 md:grid-cols-2">
                    @foreach ($socials as $platform => $profile)
                        <x-ui.contact-card :label="__('contact.platforms.'.$platform)" :value="$profile['handle']" :href="$profile['url']" :icon="'fab-'.$platform" />
                    @endforeach
                </div>
            </x-ui.container>
        </section>
    @endif

    <x-ui.container class="py-section">
        <x-sections.cta-banner :heading="__('contact.labels.plan_trip')" :description="__('contact.closing')" data-contact-section="final-cta" />
    </x-ui.container>
@endsection
