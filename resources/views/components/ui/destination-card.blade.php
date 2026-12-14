@props(['name', 'image'])
<figure {{ $attributes->class(['surface-card min-w-0']) }}>
    <div class="aspect-[4/3] overflow-hidden bg-brand-soft"><x-ui.picture :image="$image" /></div>
    <figcaption class="p-6">
        <p class="eyebrow mb-3 text-brand-muted">{{ __('common.destination_inspiration') }}</p>
        <h3 class="text-2xl">{{ $name }}</h3>
        <p class="mt-3 text-xs leading-6 text-brand-muted">{{ __('home.inspiration.notice') }}</p>
    </figcaption>
</figure>
