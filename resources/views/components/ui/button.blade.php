@props(['href' => null, 'variant' => 'primary', 'type' => 'button', 'disabled' => false, 'arrow' => false])
@php
    if (! in_array($variant, ['primary', 'secondary', 'outline', 'inverse'], true)) {
        throw new InvalidArgumentException('Unknown button variant.');
    }
    $tag = $href ? ($disabled ? 'span' : 'a') : 'button';
@endphp
<{{ $tag }} {{ $attributes->class(['btn', 'btn-'.$variant]) }}
    @if ($tag === 'a') href="{{ $href }}"
    @elseif ($tag === 'button') type="{{ $type }}" @disabled($disabled)
    @else role="link" aria-disabled="true" @endif>
    {{ $slot }}
    @if ($arrow)<x-heroicon-o-arrow-right class="size-4 shrink-0" aria-hidden="true" />@endif
</{{ $tag }}>
