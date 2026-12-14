@props(['heading' => null, 'description' => null])
<div {{ $attributes->class(['rounded-card border border-brand-navy/10 bg-brand-soft px-6 py-12 text-center sm:px-10']) }}>
    <x-heroicon-o-globe-alt class="mx-auto mb-5 size-10 text-brand-navy" aria-hidden="true" />
    @if ($heading)<h2 class="text-2xl sm:text-3xl">{{ $heading }}</h2>@endif
    @if ($description)<p class="mx-auto mt-4 max-w-prose text-brand-muted">{{ $description }}</p>@endif
    @if ($slot->isNotEmpty())<div class="mt-6 flex flex-wrap justify-center gap-4">{{ $slot }}</div>@endif
</div>
