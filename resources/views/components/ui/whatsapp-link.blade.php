@props(['label' => null, 'iconClass' => 'size-5'])
@if ($whatsapp = \App\Support\ContactLinks::whatsapp())
    <a {{ $attributes->class(['inline-flex items-center gap-2']) }} href="{{ $whatsapp }}" rel="noopener noreferrer"
       aria-label="{{ __('contact.labels.whatsapp') }}: {{ \App\Support\ContactLinks::whatsappDisplay() }}">
        <x-fab-whatsapp class="{{ $iconClass }} shrink-0" aria-hidden="true" />
        <span>{{ $label ?? \App\Support\ContactLinks::whatsappDisplay() }}</span>
    </a>
@endif
