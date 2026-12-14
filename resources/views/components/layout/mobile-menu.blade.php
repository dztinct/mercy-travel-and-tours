@props(['navigation', 'currentPage' => null])
<dialog x-ref="dialog" id="mobile-menu" class="mobile-dialog" aria-labelledby="mobile-menu-title"
        x-on:cancel.prevent="closeMenu()" x-on:close="onClosed()" x-on:click="onBackdrop($event)">
    <div class="flex items-center justify-between gap-4 border-b border-brand-navy/10 pb-5">
        <h2 id="mobile-menu-title" class="text-2xl">{{ __('navigation.menu') }}</h2>
        <button x-ref="closeButton" type="button" class="inline-flex size-12 shrink-0 items-center justify-center rounded-full border border-brand-navy/20"
                aria-label="{{ __('common.close_menu') }}" x-on:click="closeMenu()" autofocus><x-heroicon-o-x-mark class="size-6" aria-hidden="true" /></button>
    </div>
    <nav aria-label="{{ __('navigation.primary') }}" class="grid gap-1 py-6">
        @foreach ($navigation as $name => $key)
            <a href="{{ \App\Support\LocalizedRoute::url($name) }}" class="nav-link justify-between py-3 text-base" x-on:click="closeMenu()"
               @if ($currentPage === $name || ($name === 'packages.index' && $currentPage === 'packages.show')) aria-current="page" @endif>
                {{ __('navigation.'.$key) }}<x-heroicon-o-chevron-right class="size-4 shrink-0" aria-hidden="true" />
            </a>
        @endforeach
    </nav>
    <x-ui.button :href="\App\Support\LocalizedRoute::url('enquiry')" class="w-full" x-on:click="closeMenu()" :arrow="true">{{ __('navigation.plan_trip') }}</x-ui.button>
    <div class="mt-8 border-t border-brand-navy/10 pt-6"><x-layout.language-switcher /></div>
    @if ($telephone = \App\Support\ContactLinks::telephone(config('mercy-travel.phones.primary.e164')))
        <a href="{{ $telephone }}" class="mt-6 inline-flex min-h-11 items-center gap-2 text-sm font-medium"><x-heroicon-o-phone class="size-4" aria-hidden="true" />{{ config('mercy-travel.phones.primary.display') }}</a>
    @endif
    <div class="mt-3"><x-ui.whatsapp-link class="min-h-11 text-sm font-medium" /></div>
</dialog>
