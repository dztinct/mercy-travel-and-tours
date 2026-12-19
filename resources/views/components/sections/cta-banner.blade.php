@props(['heading' => null, 'description' => null, 'image' => 'swiss-alps'])
<section {{ $attributes->class(['on-dark overflow-hidden rounded-card bg-brand-navy text-white']) }}>
    <div class="grid items-stretch lg:grid-cols-[1.3fr_1fr]">
        <div class="px-6 py-10 sm:p-10 lg:p-14">
            <h2 class="section-title text-white">{{ $heading ?? __('home.cta.heading') }}</h2>
            <p class="mt-5 max-w-prose text-white">{{ $description ?? __('home.cta.description') }}</p>
            <div class="mt-8"><x-ui.button :href="\App\Support\LocalizedRoute::url('enquiry')" :arrow="true">{{ __('navigation.plan_trip') }}</x-ui.button></div>
        </div>
        @if ($image)
            <figure class="relative min-h-64 overflow-hidden">
                <div class="absolute inset-0"><x-ui.picture :image="$image" sizes="(min-width: 64rem) 42vw, 100vw" /></div>
                {{-- <figcaption class="absolute right-0 bottom-0 left-0 bg-brand-deep/90 p-4 text-xs leading-6 text-white">{{ __('common.illustrative_image') }}</figcaption> --}}
            </figure>
        @endif
    </div>
</section>
