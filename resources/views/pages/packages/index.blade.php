@extends('layouts.public')

@section('content')
    <x-ui.page-hero :heading="__('packages.heading')" :description="__('packages.intro')" />
    <x-ui.container class="section-space">
        <x-ui.breadcrumb :items="[['label' => __('navigation.packages')]]" class="mb-8" />
        <livewire:holiday-package-listing />
    </x-ui.container>
@endsection
