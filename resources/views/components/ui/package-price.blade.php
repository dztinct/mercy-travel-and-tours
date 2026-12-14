@props(['package'])
@if ($package->price_type !== \App\Enums\HolidayPackagePriceType::OnRequest && $package->price_amount > 0 && preg_match('/^[A-Z]{3}$/D', $package->currency ?? ''))
    @if ($package->price_type === \App\Enums\HolidayPackagePriceType::From){{ __('common.from') }} @endif
    {{ \Illuminate\Support\Number::currency($package->price_amount, in: $package->currency, locale: app()->getLocale() === 'de' ? 'de_DE' : 'en_GB') }}
@else
    {{ __('common.request_quotation') }}
@endif
