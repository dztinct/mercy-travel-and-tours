@extends('layouts.public')

@section('content')
    <x-ui.page-hero :heading="__('enquiry.heading')" :eyebrow="__('navigation.enquiry')" :description="__('enquiry.intro', ['company' => config('mercy-travel.name')])" data-enquiry-section="hero" />
    <x-ui.container class="py-section">
        <x-ui.breadcrumb :items="[['label' => __('navigation.enquiry')]]" class="mb-10" />
        <x-forms.enquiry :configuration="$formConfiguration" />
    </x-ui.container>
@endsection
