@props(['inverse' => false])
<div {{ $attributes->class(['flex flex-wrap gap-3']) }}>
    @if ($telephone = \App\Support\ContactLinks::telephone(config('mercy-travel.phones.primary.e164')))
        <x-ui.button :href="$telephone" :variant="$inverse ? 'inverse' : 'outline'"><x-heroicon-o-phone class="size-4 shrink-0" aria-hidden="true" />{{ __('contact.labels.call') }}</x-ui.button>
    @endif
    <x-ui.button :href="'mailto:'.config('mercy-travel.email')" :variant="$inverse ? 'inverse' : 'outline'"><x-heroicon-o-envelope class="size-4 shrink-0" aria-hidden="true" />{{ __('contact.labels.email') }}</x-ui.button>
    <x-ui.whatsapp-link :class="'btn '.($inverse ? 'btn-inverse' : 'btn-outline')" />
</div>
