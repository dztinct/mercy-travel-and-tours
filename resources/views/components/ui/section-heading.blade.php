@props(['heading', 'eyebrow' => null, 'description' => null, 'centered' => false, 'level' => 2])
@php($tag = in_array((int) $level, [2, 3], true) ? 'h'.(int) $level : 'h2')
<div {{ $attributes->class(['max-w-3xl', 'mx-auto text-center' => $centered]) }}>
    @if ($eyebrow)<p class="eyebrow mb-4 text-brand-muted">{{ $eyebrow }}</p>@endif
    <{{ $tag }} class="section-title">{{ $heading }}</{{ $tag }}>
    @if ($description)<p class="mt-5 max-w-prose text-brand-muted {{ $centered ? 'mx-auto' : '' }}">{{ $description }}</p>@endif
</div>
