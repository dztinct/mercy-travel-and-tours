@php($icons = ['heroicon-o-shield-check', 'heroicon-o-heart', 'heroicon-o-sparkles', 'heroicon-o-globe-alt'])
<div {{ $attributes->class(['border-b border-brand-navy/10 bg-brand-soft']) }}>
    <x-ui.container>
        <ul class="grid grid-cols-1 gap-6 py-8 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
            @foreach (__('home.trust') as $label)
                <li class="flex items-center gap-3 text-sm font-medium text-brand-navy"><x-dynamic-component :component="$icons[$loop->index]" class="size-6 shrink-0" aria-hidden="true" />{{ $label }}</li>
            @endforeach
        </ul>
    </x-ui.container>
</div>
