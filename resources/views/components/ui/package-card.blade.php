@props(['package'])
{{-- Defensive visibility check; callers must still retrieve cards through published(). --}}
@if ($package->status === \App\Enums\HolidayPackageStatus::Published && $package->published_at?->lte(now()) && ! $package->trashed())
    @php
        $locale = app()->getLocale();
        $details = \App\Support\LocalizedRoute::url('packages.show', ['slug' => $package->slug]);
    @endphp
    <article {{ $attributes->class(['surface-card flex h-full min-w-0 flex-col']) }}>
        <x-ui.package-image :package="$package" />
        <div class="flex flex-1 flex-col p-6">
            <p class="mb-3 text-xs font-semibold tracking-wide text-brand-muted">{{ $package->category->label() }}</p>
            <h3 class="text-2xl leading-tight"><a href="{{ $details }}" class="hover:underline">{{ $package->getTranslation('title', $locale, false) }}</a></h3>
            <p class="mt-4 text-sm leading-7 text-brand-muted">{{ $package->getTranslation('short_description', $locale, false) }}</p>
            <dl class="mt-5 grid gap-2 text-sm text-brand-muted">
                @foreach (['destination', 'travel_period', 'duration'] as $field)
                    @if ($value = $package->getTranslation($field, $locale, false))
                        <div><dt class="inline font-medium">{{ __('common.'.$field) }}:</dt> <dd class="inline">{{ $value }}</dd></div>
                    @endif
                @endforeach
            </dl>
            <p class="mt-5 mb-6 font-semibold text-brand-navy">
                <x-ui.package-price :package="$package" />
            </p>
            <div class="mt-auto flex flex-wrap gap-3">
                <x-ui.button :href="$details" variant="outline">{{ __('common.view_details') }}</x-ui.button>
                <x-ui.button :href="\App\Support\LocalizedRoute::url('enquiry', ['service' => 'holiday-packages', 'package' => $package->slug])">{{ __('common.enquire_now') }}</x-ui.button>
            </div>
        </div>
    </article>
@endif
