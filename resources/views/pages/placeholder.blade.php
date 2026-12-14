@extends('layouts.public')

@section('content')
    <x-ui.page-hero :heading="$heading" :eyebrow="__('home.hero.eyebrow')" />
    <x-ui.container class="section-space">
        @if ($context['name'] !== 'home')<x-ui.breadcrumb :items="[['label' => $heading]]" class="mb-8" />@endif
        <x-ui.empty-state :description="__('common.page_in_preparation')">
            <x-ui.button :href="\App\Support\LocalizedRoute::url('contact')" variant="secondary">{{ __('common.contact_us') }}</x-ui.button>
        </x-ui.empty-state>
        @if ($legal)<p class="mt-6 max-w-prose text-brand-muted">{{ __('legal.pending') }}</p>@endif
    </x-ui.container>
@endsection
