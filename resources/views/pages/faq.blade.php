@extends('layouts.public')

@section('content')
    <x-ui.page-hero :heading="__('faq.heading')" :description="__('faq.intro')" :eyebrow="__('navigation.faq')" data-faq-section="hero" />
    <section class="section-space" aria-labelledby="faq-questions-heading" data-faq-section="questions">
        <x-ui.container>
            <x-ui.breadcrumb :items="[['label' => __('navigation.faq')]]" class="mb-10" />
            <h2 id="faq-questions-heading" class="sr-only">{{ __('faq.questions_heading') }}</h2>
            <div class="mx-auto grid max-w-4xl gap-4">
                @foreach (__('faq.items') as $faq)
                    <x-ui.accordion :id="'faq-'.$loop->iteration" :question="$faq['question']" :answer="$faq['answer']" />
                @endforeach
            </div>
        </x-ui.container>
    </section>
    <x-ui.container class="pb-section">
        <section class="rounded-card bg-brand-soft p-6 sm:p-10" data-faq-section="contact">
            <x-ui.section-heading :heading="__('faq.closing.heading')" :description="__('faq.closing.description')" />
            <x-sections.contact-actions class="mt-8" />
            <div class="mt-4"><x-ui.button :href="\App\Support\LocalizedRoute::url('enquiry')" :arrow="true">{{ __('navigation.plan_trip') }}</x-ui.button></div>
        </section>
    </x-ui.container>
@endsection
