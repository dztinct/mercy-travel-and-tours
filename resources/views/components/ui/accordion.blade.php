@props(['id', 'question', 'answer'])
<details {{ $attributes->class(['group rounded-card border border-brand-navy/15 bg-white px-6']) }} x-data="faqAccordion" x-on:toggle="sync()">
    {{-- Native summary exposes expanded state without JS; avoid a stale hardcoded ARIA value. --}}
    <summary id="{{ $id }}-question" aria-controls="{{ $id }}-answer" x-bind:aria-expanded="expanded"
             class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-5 py-5 font-semibold text-brand-navy [&::-webkit-details-marker]:hidden">
        <span>{{ $question }}</span>
        <x-heroicon-o-chevron-down class="size-5 shrink-0 group-open:rotate-180" aria-hidden="true" />
    </summary>
    <div id="{{ $id }}-answer" aria-labelledby="{{ $id }}-question" class="border-t border-brand-navy/10 py-5 text-base leading-8 text-brand-muted">
        <p>{{ $answer }}</p>
    </div>
</details>
