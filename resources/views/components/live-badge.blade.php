@props(['label' => 'Live'])

<span {{ $attributes->merge(['class' => 'sd-badge-live backdrop-blur']) }}>
    <span class="sd-live-dot"></span>
    {{ $label }}
</span>
