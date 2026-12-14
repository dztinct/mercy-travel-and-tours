@extends('layouts.public')

@section('content')
    <x-ui.container class="pt-6">
        <x-ui.breadcrumb :items="[['label' => __('navigation.packages'), 'href' => \App\Support\LocalizedRoute::url('packages.index')], ['label' => $text['title']]]" />
    </x-ui.container>
    <section class="section-space">
        <x-ui.container class="grid items-start gap-10 lg:grid-cols-2 lg:gap-14">
            <x-ui.package-image :package="$package" loading="eager" class="rounded-card" />
            <div class="min-w-0">
                <p class="eyebrow text-brand-muted">{{ $package->category->label() }}</p>
                <h1 class="section-title mt-4">{{ $text['title'] }}</h1>
                <p class="mt-6 whitespace-pre-line leading-8 text-brand-muted">{{ $text['short_description'] }}</p>
                <dl class="mt-6 grid gap-3 text-sm">
                    @foreach (['destination', 'travel_period', 'duration', 'target_audience'] as $field)
                        @if ($text[$field] !== '')<div><dt class="font-semibold">{{ __('packages.fields.'.$field) }}</dt><dd class="mt-1 whitespace-pre-line text-brand-muted">{{ $text[$field] }}</dd></div>@endif
                    @endforeach
                </dl>
                <p class="mt-8 text-xl font-semibold"><x-ui.package-price :package="$package" /></p>
                <x-ui.button :href="\App\Support\LocalizedRoute::url('enquiry', ['service' => 'holiday-packages', 'package' => $package->slug])" class="mt-6" :arrow="true">{{ __('packages.enquire') }}</x-ui.button>
                <p class="mt-5 text-sm leading-7 text-brand-muted">{{ __('packages.notice') }}</p>
            </div>
        </x-ui.container>
    </section>
    <x-ui.container class="pb-section">
        @if ($isExcursion)<p class="mb-10 rounded-card border-l-4 border-brand-gold bg-brand-soft p-6 leading-8" data-excursion-notice>{{ __('packages.excursion_notice') }}</p>@endif
        <div class="grid gap-10 lg:max-w-4xl">
            @foreach (['overview', 'highlights', 'activities', 'participation_details', 'inclusions', 'exclusions', 'itinerary', 'pricing_information', 'important_information'] as $field)
                @php($isList = in_array($field, \App\Models\HolidayPackage::TRANSLATED_LISTS, true))
                @if ($isList ? count($lists[$field]) : $text[$field] !== '')
                    <section id="package-{{ $field }}" data-package-section="{{ $field }}">
                        <h2 class="text-2xl sm:text-3xl">{{ $isExcursion && $field === 'inclusions' ? __('packages.potential_inclusions') : __('packages.sections.'.$field) }}</h2>
                        @if ($isList)
                            <ul role="list" class="mt-5 list-disc space-y-3 pl-6 text-brand-muted">
                                @foreach ($lists[$field] as $item)<li class="whitespace-pre-line leading-8">{{ $item }}</li>@endforeach
                            </ul>
                        @else<p class="mt-5 whitespace-pre-line leading-8 text-brand-muted">{{ $text[$field] }}</p>@endif
                    </section>
                @endif
            @endforeach
        </div>
        @if ($gallery)
            <section class="mt-12" data-package-section="gallery">
                <h2 class="text-2xl sm:text-3xl">{{ __('packages.sections.gallery') }}</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($gallery as $image)
                        <figure class="surface-card"><img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" width="{{ $image['width'] }}" height="{{ $image['height'] }}" loading="lazy" decoding="async" class="aspect-[4/3] w-full object-cover"><figcaption class="p-4 text-sm text-brand-muted">{{ $image['alt'] }}</figcaption></figure>
                    @endforeach
                </div>
            </section>
        @endif
        @if ($relatedPackages->isNotEmpty())
            <section class="mt-14" data-package-section="related">
                <h2 class="text-2xl sm:text-3xl">{{ __('packages.sections.related') }}</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedPackages as $related)<x-ui.package-card :package="$related" />@endforeach
                </div>
            </section>
        @endif
        <div class="mt-12"><x-ui.button :href="\App\Support\LocalizedRoute::url('packages.index')" variant="outline">{{ __('common.back_to_packages') }}</x-ui.button></div>
    </x-ui.container>
@endsection
