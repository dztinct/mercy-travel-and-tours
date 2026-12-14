@props(['field', 'configuration', 'prefix', 'type' => 'text', 'required' => false])
<div class="min-w-0">
    <label for="{{ $prefix }}-{{ $field }}" class="mb-2 block text-sm font-semibold">{{ __('enquiry.fields.'.$field) }}@if ($required)<span aria-hidden="true"> *</span>@endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $prefix }}-{{ $field }}" data-field="{{ $field }}" x-model="fields.{{ $field }}" rows="4" maxlength="{{ $configuration['limits'][$field] }}"
                  aria-describedby="{{ $prefix }}-{{ $field }}-error" :aria-invalid="Boolean(errors.{{ $field }})"
                  class="min-h-32 w-full rounded-lg border border-brand-muted placeholder:text-brand-muted bg-white px-4 py-3 text-base"></textarea>
    @else
        <input id="{{ $prefix }}-{{ $field }}" data-field="{{ $field }}" type="{{ $type }}" x-model="fields.{{ $field }}" @required($required)
               @if ($type === 'number') min="1" max="{{ $configuration['maxPeople'] }}" step="1" inputmode="numeric" @else maxlength="{{ $configuration['limits'][$field] }}" @endif
               aria-describedby="{{ $prefix }}-{{ $field }}-error" :aria-invalid="Boolean(errors.{{ $field }})"
               class="min-h-12 w-full rounded-lg border border-brand-muted placeholder:text-brand-muted bg-white px-4 text-base">
    @endif
    <p id="{{ $prefix }}-{{ $field }}-error" x-show="errors.{{ $field }}" x-text="errors.{{ $field }}" class="mt-2 text-sm font-semibold text-brand-navy"></p>
</div>
