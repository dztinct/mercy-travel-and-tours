@php($socials = \App\Support\ContactLinks::socialProfiles())
<footer class="on-dark bg-brand-deep text-white" data-public-footer>
    <x-ui.container>
        <div class="grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-[1.15fr_0.8fr_1fr_1.25fr] lg:gap-8 lg:py-18">
            <div class="min-w-0">
                <a href="{{ \App\Support\LocalizedRoute::url('home') }}" class="inline-block max-w-64 font-serif text-3xl leading-tight">{{ config('mercy-travel.name') }}</a>
                <p class="mt-5 max-w-64 text-sm leading-7 text-white/85">{{ __('footer.tagline') }}</p>
                @if ($socials)
                    <p class="mt-6 text-sm font-semibold">{{ __('footer.social') }}</p>
                    <ul class="mt-2 space-y-2" data-footer-socials>
                        @foreach ($socials as $platform => $profile)
                            <li class="min-w-0">
                                @if ($profile['url'])
                                    <a href="{{ $profile['url'] }}" class="footer-link max-w-full gap-3" rel="noopener noreferrer" aria-label="{{ __('contact.platforms.'.$platform) }}: {{ $profile['handle'] }}">
                                        <x-dynamic-component :component="'fab-'.$platform" class="size-4 shrink-0 text-brand-gold-light" aria-hidden="true" />
                                        <span class="min-w-0 break-all">{{ $profile['handle'] }}</span>
                                    </a>
                                @else
                                    <span class="inline-flex min-h-11 max-w-full items-center gap-3 text-sm">
                                        <x-dynamic-component :component="'fab-'.$platform" class="size-4 shrink-0 text-brand-gold-light" aria-hidden="true" />
                                        <span class="sr-only">{{ __('contact.platforms.'.$platform) }}: </span>
                                        <span class="min-w-0 break-all">{{ $profile['handle'] }}</span>
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <nav aria-label="{{ __('footer.quick_links') }}">
                <h2 class="mb-3 font-sans text-sm font-semibold text-brand-gold-light">{{ __('footer.quick_links') }}</h2>
                <ul>
                    @foreach (['home' => 'home', 'about' => 'about', 'packages.index' => 'packages', 'enquiry' => 'enquiry', 'faq' => 'faq'] as $name => $key)
                        <li><a class="footer-link" href="{{ \App\Support\LocalizedRoute::url($name) }}">{{ __('navigation.'.$key) }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <nav aria-label="{{ __('footer.services') }}">
                <h2 class="mb-3 font-sans text-sm font-semibold text-brand-gold-light">{{ __('footer.services') }}</h2>
                <ul>
                    @foreach (__('services.items') as $id => $service)
                        <li><a class="footer-link" href="{{ \App\Support\LocalizedRoute::url('enquiry', ['service' => $id]) }}">{{ $service['title'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div class="min-w-0">
                <h2 class="mb-3 font-sans text-sm font-semibold text-brand-gold-light">{{ __('footer.contact') }}</h2>
                <address class="text-sm not-italic">
                    <p class="flex items-start gap-3 py-3"><x-heroicon-o-map-pin class="mt-1 size-4 shrink-0 text-brand-gold-light" aria-hidden="true" />{{ config('mercy-travel.location.'.app()->getLocale()) }}</p>
                    @foreach (array_merge([config('mercy-travel.phones.primary')], config('mercy-travel.phones.secondary')) as $phone)
                        @if ($telephone = \App\Support\ContactLinks::telephone($phone['e164']))
                            <a class="footer-link flex gap-3" href="{{ $telephone }}"><x-heroicon-o-phone class="size-4 shrink-0 text-brand-gold-light" aria-hidden="true" />{{ $phone['display'] }}</a>
                        @endif
                    @endforeach
                    <a class="footer-link flex items-start gap-3" href="mailto:{{ config('mercy-travel.email') }}"><x-heroicon-o-envelope class="mt-1 size-4 shrink-0 text-brand-gold-light" aria-hidden="true" /><span class="min-w-0 break-all">{{ config('mercy-travel.email') }}</span></a>
                    <x-ui.whatsapp-link class="footer-link gap-3" icon-class="size-4 text-brand-gold-light" />
                </address>
            </div>
        </div>
        {{-- <div class="flex flex-col gap-2 border-t border-white/15 py-6 text-xs sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ now()->year }} {{ config('mercy-travel.name') }}. {{ __('footer.copyright') }}.</p>
            <nav aria-label="{{ __('footer.legal') }}" class="flex flex-wrap gap-x-6">
                <a class="footer-link text-xs" href="{{ \App\Support\LocalizedRoute::url('impressum') }}">{{ __('navigation.impressum') }}</a>
                <a class="footer-link text-xs" href="{{ \App\Support\LocalizedRoute::url('privacy') }}">{{ __('navigation.privacy') }}</a>
            </nav>
        </div> --}}
    </x-ui.container>
</footer>
