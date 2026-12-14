<div>
    <form method="get" action="{{ \App\Support\LocalizedRoute::url('packages.index') }}" wire:submit="applyFilters" class="grid items-end gap-4 rounded-card bg-brand-soft p-6 md:grid-cols-[1.5fr_1fr_auto]">
        <div>
            <label for="package-search" class="mb-2 block text-sm font-semibold">{{ __('common.search') }}</label>
            <input id="package-search" name="search" type="search" maxlength="100" value="{{ $search }}" wire:model.live.debounce.350ms="search"
                   placeholder="{{ __('packages.search_placeholder') }}" class="min-h-12 w-full rounded-lg border border-brand-muted placeholder:text-brand-muted bg-white px-4 text-base">
        </div>
        <div>
            <label for="package-category" class="mb-2 block text-sm font-semibold">{{ __('common.category') }}</label>
            <select id="package-category" name="category" wire:model.live="category" class="min-h-12 w-full rounded-lg border border-brand-muted placeholder:text-brand-muted bg-white px-4 text-base">
                <option value="">{{ __('common.all_categories') }}</option>
                @foreach ($categories as $option)<option value="{{ $option->value }}" @selected($category === $option->value)>{{ $option->label() }}</option>@endforeach
            </select>
        </div>
        <x-ui.button type="submit" wire:loading.attr="disabled">{{ __('common.search') }}</x-ui.button>
    </form>
    <div class="my-6 flex flex-wrap items-center justify-between gap-3">
        <p role="status" aria-live="polite" aria-atomic="true" class="text-sm text-brand-muted">{{ __('packages.results_count', ['count' => $packages->total()]) }}</p>
        <a href="{{ \App\Support\LocalizedRoute::url('packages.index') }}" wire:click.prevent="resetFilters" class="text-link inline-flex min-h-11 items-center text-sm font-semibold">{{ __('common.reset_filters') }}</a>
    </div>
    <p wire:loading role="status" class="mb-4 text-sm text-brand-muted">{{ __('packages.loading') }}</p>
    <div id="package-results" wire:loading.attr="aria-busy">
        <h2 class="sr-only">{{ __('navigation.packages') }}</h2>
        @if ($packages->count())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($packages as $package)<div wire:key="package-{{ $package->id }}-{{ app()->getLocale() }}"><x-ui.package-card :package="$package" /></div>@endforeach
            </div>
        @else
            <x-ui.empty-state :heading="__('common.no_packages')" :description="$search !== '' || $category !== '' ? __('packages.no_results') : __('packages.empty')">
                <x-ui.button :href="\App\Support\LocalizedRoute::url('contact')">{{ __('common.contact_us') }}</x-ui.button>
            </x-ui.empty-state>
        @endif
    </div>
    @if ($packages->hasPages())
        <nav aria-label="{{ __('packages.pagination.label') }}" class="mt-10 flex flex-wrap items-center justify-between gap-4">
            @if ($packages->onFirstPage())<span class="text-sm text-brand-muted">{{ __('common.previous') }}</span>
            @else<a href="{{ $packages->previousPageUrl() }}" wire:click.prevent="previousPage" rel="prev" class="btn btn-outline">{{ __('common.previous') }}</a>@endif
            <span class="text-sm text-brand-muted">{{ __('packages.pagination.page', ['current' => $packages->currentPage(), 'last' => $packages->lastPage()]) }}</span>
            @if ($packages->hasMorePages())<a href="{{ $packages->nextPageUrl() }}" wire:click.prevent="nextPage" rel="next" class="btn btn-outline">{{ __('common.next') }}</a>
            @else<span class="text-sm text-brand-muted">{{ __('common.next') }}</span>@endif
        </nav>
    @endif
    <noscript><p class="mt-6 text-sm text-brand-muted">{{ __('packages.no_javascript') }}</p></noscript>
</div>
