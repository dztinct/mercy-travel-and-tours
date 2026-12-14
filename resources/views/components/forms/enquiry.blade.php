@props(['configuration', 'id' => 'travel-enquiry'])
<section {{ $attributes }} aria-labelledby="{{ $id }}-heading" data-enquiry-component>
    <h2 id="{{ $id }}-heading" class="section-title">{{ __('enquiry.form_heading') }}</h2>
    <p class="mt-5 max-w-prose leading-8 text-brand-muted">{{ __('enquiry.confirmation_notice', ['company' => config('mercy-travel.name')]) }}</p>
    <div id="{{ $id }}-privacy" class="my-8 rounded-card bg-brand-soft p-6 text-sm leading-7">
        <p>{{ __('enquiry.privacy_notice') }}</p>
        <a class="text-link mt-3 inline-flex min-h-11 items-center font-semibold" href="{{ \App\Support\LocalizedRoute::url('privacy') }}">{{ __('navigation.privacy') }}</a>
    </div>

    <div x-data="enquiryForm(@js($configuration))" x-cloak data-enquiry-client>
        {{-- Controls intentionally have no name: even a native fallback cannot serialize personal entries into a URL. --}}
        <form autocomplete="off" novalidate x-on:submit.prevent="prepare()" x-on:input="changed($event.target.dataset.field)" x-on:change="changed($event.target.dataset.field)" aria-labelledby="{{ $id }}-heading" aria-describedby="{{ $id }}-privacy">
            <div x-ref="errors" x-show="Object.keys(errors).length" tabindex="-1" role="alert" class="mb-8 rounded-card border-2 border-brand-navy p-6">
                <h3 class="font-sans font-semibold">{{ __('enquiry.validation.heading') }}</h3>
                <ul class="mt-3 list-disc space-y-2 pl-5">
                    <template x-for="(error, field) in errors" :key="field"><li><a :href="'#{{ $id }}-' + field" x-on:click.prevent="focusError(field)" x-text="error" class="text-link inline-flex min-h-11 items-center"></a></li></template>
                </ul>
            </div>
            <p class="mb-6 text-sm text-brand-muted">{{ __('enquiry.required_help') }}</p>
            <div class="grid gap-6 md:grid-cols-2">
                <x-forms.enquiry-field field="name" :configuration="$configuration" :prefix="$id" :required="true" />
                <div class="min-w-0">
                    <label for="{{ $id }}-service" class="mb-2 block text-sm font-semibold">{{ __('enquiry.fields.service') }} <span aria-hidden="true">*</span></label>
                    <select id="{{ $id }}-service" data-field="service" x-model="fields.service" x-on:change="serviceChanged()" required :aria-invalid="Boolean(errors.service)" aria-describedby="{{ $id }}-service-error" class="min-h-12 w-full rounded-lg border border-brand-muted placeholder:text-brand-muted bg-white px-4 text-base">
                        <option value="">{{ __('enquiry.options.select_service') }}</option>
                        @foreach ($configuration['services'] as $service)<option value="{{ $service['id'] }}" @selected($configuration['initialService'] === $service['id'])>{{ $service['label'] }}</option>@endforeach
                    </select>
                    <p id="{{ $id }}-service-error" x-show="errors.service" x-text="errors.service" class="mt-2 text-sm font-semibold"></p>
                </div>
                <div x-show="fields.service === 'holiday-packages'" class="min-w-0 md:col-span-2">
                    <label for="{{ $id }}-package" class="mb-2 block text-sm font-semibold">{{ __('enquiry.fields.package') }}</label>
                    <select id="{{ $id }}-package" data-field="package" x-model="fields.package" x-on:change="contextChanged()" :disabled="fields.service !== 'holiday-packages'" :aria-invalid="Boolean(errors.package)" aria-describedby="{{ $id }}-package-error" class="min-h-12 w-full rounded-lg border border-brand-muted placeholder:text-brand-muted bg-white px-4 text-base">
                        <option value="">{{ __('enquiry.options.select_package') }}</option>
                        @foreach ($configuration['packages'] as $package)<option value="{{ $package['slug'] }}" @selected($configuration['initialPackage'] === $package['slug'])>{{ $package['title'] }}</option>@endforeach
                    </select>
                    <p id="{{ $id }}-package-error" x-show="errors.package" x-text="errors.package" class="mt-2 text-sm font-semibold"></p>
                    @if (! $configuration['packages'])<p class="mt-3 text-sm text-brand-muted">{{ __('enquiry.no_packages') }}</p>@endif
                </div>
                <div class="md:col-span-2"><x-forms.enquiry-field field="destination" :configuration="$configuration" :prefix="$id" /></div>
            </div>
            <label class="my-8 flex min-h-12 items-start gap-3 rounded-card bg-brand-soft p-5">
                <input type="checkbox" class="mt-1 size-5 shrink-0 accent-brand-navy" :checked="educational" :disabled="selectedPackage?.educational === true" x-on:change="schoolGroup = $event.target.checked; contextChanged()">
                <span class="text-sm leading-7">{{ __('enquiry.school_toggle') }}</span>
            </label>
            <fieldset x-show="!educational" :disabled="educational" class="grid gap-6 md:grid-cols-2">
                <legend class="sr-only">{{ __('enquiry.travel_details') }}</legend>
                <x-forms.enquiry-field field="period" :configuration="$configuration" :prefix="$id" />
                <x-forms.enquiry-field field="travellers" type="number" :configuration="$configuration" :prefix="$id" />
            </fieldset>
            <fieldset x-show="educational" :disabled="!educational" class="rounded-card border border-brand-navy/20 p-5 sm:p-8">
                <legend class="px-2 font-semibold">{{ __('enquiry.school_heading') }}</legend>
                <p class="mb-6 text-sm leading-7 text-brand-muted">{{ __('enquiry.school_help') }}</p>
                <div class="grid gap-6 md:grid-cols-2">
                    <x-forms.enquiry-field field="school" :configuration="$configuration" :prefix="$id" :required="true" />
                    <x-forms.enquiry-field field="representative" :configuration="$configuration" :prefix="$id" :required="true" />
                    <x-forms.enquiry-field field="students" type="number" :configuration="$configuration" :prefix="$id" />
                    <x-forms.enquiry-field field="school_period" :configuration="$configuration" :prefix="$id" />
                    <div class="md:col-span-2"><x-forms.enquiry-field field="school_requirements" type="textarea" :configuration="$configuration" :prefix="$id" /></div>
                </div>
            </fieldset>
            <div class="mt-6"><x-forms.enquiry-field field="message" type="textarea" :configuration="$configuration" :prefix="$id" /></div>
            <x-ui.button type="submit" class="mt-8" :arrow="true">{{ __('enquiry.actions.prepare') }}</x-ui.button>
        </form>

        <section x-show="prepared !== ''" class="mt-10 rounded-card border border-brand-navy/20 bg-brand-soft p-5 sm:p-8" aria-labelledby="{{ $id }}-review">
            <h3 id="{{ $id }}-review" x-ref="review" tabindex="-1" class="text-2xl">{{ __('enquiry.review_heading') }}</h3>
            <label for="{{ $id }}-preview" class="mt-6 mb-2 block text-sm font-semibold">{{ __('enquiry.preview_label') }}</label>
            <textarea id="{{ $id }}-preview" x-ref="preview" :value="prepared" readonly rows="14" class="w-full rounded-lg border border-brand-muted placeholder:text-brand-muted bg-white p-4 text-sm leading-7"></textarea>
            <div class="mt-6 flex flex-wrap gap-3">
                <x-ui.button x-on:click="copyMessage()" x-bind:disabled="copying" variant="outline"><x-heroicon-o-clipboard-document class="size-5" aria-hidden="true" />{{ __('enquiry.actions.copy') }}</x-ui.button>
                @if ($configuration['email'])<x-ui.button x-on:click="selectChannel('email')"><x-heroicon-o-envelope class="size-5" aria-hidden="true" />{{ __('enquiry.actions.email') }}</x-ui.button>@endif
                @if ($configuration['whatsapp'])<x-ui.button x-on:click="selectChannel('whatsapp')"><x-fab-whatsapp class="size-5" aria-hidden="true" />{{ __('enquiry.actions.whatsapp') }}</x-ui.button>@endif
            </div>
            <p role="status" aria-live="polite" aria-atomic="true" x-text="status" class="mt-4 text-sm font-semibold"></p>
            <div x-show="channel !== ''" class="mt-6 border-t border-brand-navy/20 pt-6">
                <h4 x-ref="handoff" tabindex="-1" class="text-xl">{{ __('enquiry.handoff_heading') }}</h4>
                <p x-show="channel === 'email'" class="mt-4 leading-8">{{ __('enquiry.handoff.email') }}</p>
                <p x-show="channel === 'whatsapp'" class="mt-4 leading-8">{{ __('enquiry.handoff.whatsapp') }}</p>
                <p class="mt-3 text-sm leading-7 text-brand-muted">{{ __('enquiry.handoff_help') }}</p>
                <a x-show="handoffUrl" :href="handoffUrl" rel="noopener noreferrer nofollow" class="btn btn-primary mt-6">
                    <x-fab-whatsapp x-show="channel === 'whatsapp'" class="size-5 shrink-0" aria-hidden="true" />
                    <x-heroicon-o-envelope x-show="channel === 'email'" class="size-5 shrink-0" aria-hidden="true" />
                    <span x-text="channel === 'email' ? @js(__('enquiry.open_email')) : @js(__('enquiry.open_whatsapp'))"></span>
                </a>
                <p x-show="!handoffUrl" x-text="@js(__('enquiry.link_failed'))" class="mt-4 text-sm font-semibold"></p>
            </div>
        </section>
    </div>

    <aside class="mt-10 border-t border-brand-navy/15 pt-8" aria-labelledby="{{ $id }}-direct">
        <h3 id="{{ $id }}-direct" class="text-2xl">{{ __('enquiry.direct_heading') }}</h3>
        <p class="mt-4 max-w-prose text-sm leading-7 text-brand-muted">{{ __('enquiry.direct_help') }}</p>
        <noscript><p class="mt-4 font-semibold">{{ __('enquiry.no_javascript') }}</p></noscript>
        <div class="mt-6 flex flex-wrap gap-3">
            @if ($configuration['telephone'])<x-ui.button :href="$configuration['telephone']" variant="outline"><x-heroicon-o-phone class="size-5" aria-hidden="true" />{{ __('enquiry.actions.call') }}</x-ui.button>@endif
            @if ($configuration['email'])<x-ui.button :href="'mailto:'.rawurlencode($configuration['email'])" variant="outline"><x-heroicon-o-envelope class="size-5" aria-hidden="true" />{{ __('contact.labels.email') }}</x-ui.button>@endif
            @if ($configuration['whatsapp'])<x-ui.whatsapp-link class="btn btn-outline" />@endif
        </div>
    </aside>
</section>
