@if (\App\Support\LocalizedRoute::current() !== null)
    <nav aria-label="{{ __('navigation.language') }}" class="inline-flex items-center gap-1 rounded-full border border-brand-navy/15 p-1 text-xs font-medium text-brand-navy" data-language-switcher>
        @foreach (\App\Support\LocalizedRoute::LOCALES as $locale => $label)
            <a href="{{ \App\Support\LocalizedRoute::switchUrl(request(), $locale) }}"
               class="inline-flex min-h-11 items-center rounded-full px-3 {{ app()->getLocale() === $locale ? 'bg-brand-navy text-white' : 'hover:bg-brand-soft' }}"
               lang="{{ $locale }}" hreflang="{{ $locale }}"
               @if (app()->getLocale() === $locale) aria-current="true" @endif>{{ $label }}</a>
        @endforeach
    </nav>
@endif
