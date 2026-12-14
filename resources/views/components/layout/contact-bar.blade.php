<div class="on-dark bg-brand-navy text-white">
    <x-ui.container class="flex flex-wrap items-center justify-between gap-x-6 gap-y-1 py-2 text-xs sm:text-sm">
        <p class="flex items-center gap-2"><x-heroicon-o-map-pin class="size-4 shrink-0 text-brand-gold-light" aria-hidden="true" />{{ config('mercy-travel.location.'.app()->getLocale()) }}</p>
        <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
            @if ($telephone = \App\Support\ContactLinks::telephone(config('mercy-travel.phones.primary.e164')))
            <a href="{{ $telephone }}" class="inline-flex min-h-8 items-center gap-2 underline-offset-4 hover:underline">
                <x-heroicon-o-phone class="size-4 shrink-0 text-brand-gold-light" aria-hidden="true" />{{ config('mercy-travel.phones.primary.display') }}
            </a>
            @endif
            <x-ui.whatsapp-link class="min-h-8 underline-offset-4 hover:underline" />
            <a href="mailto:{{ config('mercy-travel.email') }}" class="hidden min-h-8 items-center gap-2 underline-offset-4 hover:underline md:inline-flex">
                <x-heroicon-o-envelope class="size-4 shrink-0 text-brand-gold-light" aria-hidden="true" />{{ config('mercy-travel.email') }}
            </a>
        </div>
    </x-ui.container>
</div>
