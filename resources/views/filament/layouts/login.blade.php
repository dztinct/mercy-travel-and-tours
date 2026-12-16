@php
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $renderHookScopes = $livewire->getRenderHookScopes();
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    <div class="mercy-login">
        <a href="#fi-main-content" class="mercy-login-skip">{{ __('filament-panels::layout.skip_to_content.label') }}</a>
        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, scopes: $renderHookScopes) }}

        <aside class="mercy-login-visual" aria-labelledby="mercy-login-inspiration">
            <picture class="mercy-login-photo">
                <source media="(max-width: 63.99rem)" srcset="{{ asset('images/hero/amalfi-coast-mobile.webp') }}" width="768" height="960">
                <img src="{{ asset('images/hero/amalfi-coast-desktop.webp') }}" alt="{{ __('images.amalfi') }}"
                     width="1920" height="1080" loading="eager" fetchpriority="high" decoding="async">
            </picture>
            <div class="mercy-login-photo-shade" aria-hidden="true"></div>
            <div class="mercy-login-story">
                <p class="mercy-login-company">{{ config('mercy-travel.name') }}</p>
                <div>
                    <p class="mercy-login-eyebrow">{{ __('home.hero.eyebrow') }}</p>
                    <p id="mercy-login-inspiration" class="mercy-login-headline">{{ __('home.hero.heading') }}</p>
                    <div class="mercy-login-rule" aria-hidden="true"></div>
                    <p class="mercy-login-destination">{{ __('home.inspiration.destinations.0') }}</p>
                    <p class="mercy-login-caption">{{ __('common.illustrative_image') }}</p>
                </div>
            </div>
        </aside>

        <main id="fi-main-content" tabindex="-1" class="mercy-login-main">
            <div class="mercy-login-card">{{ $slot }}</div>
        </main>

        {{ FilamentView::renderHook(PanelsRenderHook::FOOTER, scopes: $renderHookScopes) }}
        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}
    </div>
</x-filament-panels::layout.base>
