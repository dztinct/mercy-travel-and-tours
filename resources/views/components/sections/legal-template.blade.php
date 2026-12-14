@props(['page', 'heading'])
<x-ui.page-hero :heading="$heading" :description="__('legal.template_description')" :image="null" :eyebrow="__('footer.legal')" />
<x-ui.container class="py-section">
    <x-ui.breadcrumb :items="[['label' => $heading]]" class="mb-8" />
    <aside aria-labelledby="legal-review-heading" class="mb-10 rounded-card border-l-4 border-brand-gold bg-brand-soft p-6 sm:p-8" data-legal-review>
        <h2 id="legal-review-heading" class="text-2xl">{{ __('legal.review_heading') }}</h2>
        <p class="mt-4 leading-8">{{ __('legal.pending') }}</p>
        <p class="mt-3 text-sm font-semibold leading-7">{{ __('legal.launch_blocker') }}</p>
    </aside>
    <nav aria-label="{{ __('legal.contents') }}" class="mb-12 rounded-card border border-brand-navy/15 p-6">
        <h2 class="mb-4 font-sans text-base font-semibold">{{ __('legal.contents') }}</h2>
        <ul class="grid gap-2 sm:grid-cols-2">
            @foreach (__('legal.'.$page.'_sections') as $key => $section)
                <li><a href="#legal-{{ $key }}" class="text-link inline-flex min-h-11 items-center text-sm">{{ $section['heading'] }}</a></li>
            @endforeach
        </ul>
    </nav>
    <div class="max-w-4xl space-y-12">
        @foreach (__('legal.'.$page.'_sections') as $key => $section)
            <section id="legal-{{ $key }}" tabindex="-1" aria-labelledby="legal-{{ $key }}-heading" data-legal-section="{{ $key }}">
                <h2 id="legal-{{ $key }}-heading" class="text-2xl sm:text-3xl">{{ $section['heading'] }}</h2>
                <p class="mt-5 leading-8 text-brand-muted">{{ $section['description'] }}</p>
                <h3 class="mt-5 font-sans text-sm font-semibold">{{ __('legal.supply_heading') }}</h3>
                <ul class="mt-3 list-disc space-y-3 pl-6 text-sm leading-7 text-brand-muted">
                    @foreach ($section['required'] as $item)<li>{{ $item }}</li>@endforeach
                </ul>
            </section>
        @endforeach
        <section aria-labelledby="legal-contact-heading" class="rounded-card bg-brand-soft p-6 sm:p-8">
            <h2 id="legal-contact-heading" class="text-2xl">{{ __('legal.contact_heading') }}</h2>
            <p class="mt-4 leading-8 text-brand-muted">{{ __('legal.contact_note') }}</p>
            <p class="mt-5 font-semibold">{{ config('mercy-travel.name') }}</p>
            <p class="mt-2 text-sm text-brand-muted">{{ config('mercy-travel.location.'.app()->getLocale()) }}</p>
            <x-sections.contact-actions class="mt-6" />
            <x-ui.button :href="\App\Support\LocalizedRoute::url('contact')" variant="outline" class="mt-4">{{ __('common.contact_us') }}</x-ui.button>
        </section>
    </div>
</x-ui.container>
