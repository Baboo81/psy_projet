@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'primary',
])

@if ($href)
    <a href="{{ $href }}"
        {{ $attributes->merge(['class' => 'custom-btn custom-btn-' . $variant]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}"
        {{ $attributes->merge(['class' => 'custom-btn custom-btn-' . $variant]) }}>
        {{ $slot }}
    </button>
@endif
