@props(['heading', 'description' => null, 'eyebrow' => null, 'image' => 'amalfi-hero', 'large' => false])
<section {{ $attributes->class(['on-dark relative isolate overflow-hidden bg-brand-navy text-white']) }}>
    @if ($image)
        <div class="absolute inset-0 -z-20"><x-ui.picture :image="$image" loading="eager" sizes="100vw" /></div>
        <div class="photo-overlay absolute inset-0 -z-10" aria-hidden="true"></div>
    @endif
    <x-ui.container :class="'flex flex-col justify-center py-16 sm:py-20 lg:py-24 '.($large ? 'min-h-[38rem] sm:min-h-[42rem] lg:min-h-[44rem]' : 'min-h-100 sm:min-h-116')">
        <div class="max-w-4xl">
            @if ($eyebrow)<p class="eyebrow mb-5 text-white">{{ $eyebrow }}</p>@endif
            <h1 class="page-title text-white">{{ $heading }}</h1>
            @if ($description)<p class="mt-6 max-w-2xl text-base leading-8 text-white sm:text-lg">{{ $description }}</p>@endif
            @if ($slot->isNotEmpty())<div class="mt-8 flex flex-wrap gap-4">{{ $slot }}</div>@endif
        </div>
        @if ($image)<p class="mt-10 max-w-2xl text-xs leading-6 text-white">{{ __('common.illustrative_image') }}</p>@endif
    </x-ui.container>
</section>
