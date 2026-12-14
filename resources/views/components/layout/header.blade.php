@php
    $navigation = ['home' => 'home', 'services' => 'services', 'packages.index' => 'packages', 'about' => 'about', 'contact' => 'contact', 'faq' => 'faq'];
    $currentPage = \App\Support\LocalizedRoute::current()['name'] ?? null;
@endphp
<header x-data="mobileNavigation" class="relative z-30 border-b border-brand-navy/10 bg-white" data-public-header>
    <x-layout.contact-bar />
    <x-ui.container class="flex min-h-24 items-center justify-between gap-4 py-4 xl:gap-6">
        <a x-ref="brand" href="{{ \App\Support\LocalizedRoute::url('home') }}" class="max-w-56 font-serif text-2xl leading-tight font-semibold text-brand-navy">{{ config('mercy-travel.name') }}</a>
        <nav aria-label="{{ __('navigation.primary') }}" class="hidden items-center gap-5 xl:flex">
            @foreach ($navigation as $name => $key)
                <a href="{{ \App\Support\LocalizedRoute::url($name) }}" class="nav-link"
                   @if ($currentPage === $name || ($name === 'packages.index' && $currentPage === 'packages.show')) aria-current="page" @endif>{{ __('navigation.'.$key) }}</a>
            @endforeach
        </nav>
        <div class="hidden items-center gap-4 xl:flex">
            <x-layout.language-switcher />
            <x-ui.button :href="\App\Support\LocalizedRoute::url('enquiry')">{{ __('navigation.plan_trip') }}</x-ui.button>
        </div>
        <button x-cloak x-ref="menuButton" type="button" class="inline-flex size-12 shrink-0 items-center justify-center rounded-full border border-brand-navy/20 text-brand-navy xl:hidden"
                aria-label="{{ __('common.open_menu') }}" aria-haspopup="dialog" aria-controls="mobile-menu" aria-expanded="false"
                x-bind:aria-expanded="menuOpen.toString()" x-on:click="openMenu()"><x-heroicon-o-bars-3 class="size-6" aria-hidden="true" /></button>
    </x-ui.container>
    <x-layout.mobile-menu :navigation="$navigation" :current-page="$currentPage" />
    <noscript>
        <x-ui.container class="pb-4 xl:hidden">
            <details class="rounded-card border border-brand-navy/15 px-4">
                <summary class="min-h-12 py-3 font-semibold">{{ __('navigation.menu') }}</summary>
                <nav aria-label="{{ __('navigation.primary') }}" class="grid pb-4">
                    @foreach ($navigation as $name => $key)
                        <a href="{{ \App\Support\LocalizedRoute::url($name) }}" class="nav-link"
                           @if ($currentPage === $name || ($name === 'packages.index' && $currentPage === 'packages.show')) aria-current="page" @endif>{{ __('navigation.'.$key) }}</a>
                    @endforeach
                    <a href="{{ \App\Support\LocalizedRoute::url('enquiry') }}" class="nav-link">{{ __('navigation.enquiry') }}</a>
                </nav>
                <div class="pb-4"><x-layout.language-switcher /></div>
            </details>
        </x-ui.container>
    </noscript>
</header>
