@props(['label', 'value', 'href' => null, 'icon' => 'heroicon-o-envelope'])
<article {{ $attributes->class(['surface-card min-w-0 p-6 sm:p-8']) }}>
    <span class="mb-5 inline-flex size-12 items-center justify-center rounded-full bg-brand-soft"><x-dynamic-component :component="$icon" class="size-5 text-brand-navy" aria-hidden="true" /></span>
    <h3 class="text-xl">{{ $label }}</h3>
    @if ($href)<a href="{{ $href }}" class="text-link mt-3 inline-flex min-h-11 max-w-full items-center break-all text-sm font-medium text-brand-navy">{{ $value }}</a>
    @else<p class="mt-3 break-words text-brand-muted">{{ $value }}</p>@endif
    {{ $slot }}
</article>
