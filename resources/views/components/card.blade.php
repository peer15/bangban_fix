@props([
    'variant' => 'default', // default, glass, elevated, glow
    'padding' => 'default', // default, sm, lg, none
])

@php
$variantClasses = match($variant) {
    'glass' => 'glass',
    'elevated' => 'card-elevated hover:shadow-soft-xl',
    'glow' => 'card-elevated glow-effect hover:shadow-glow',
    default => 'card-soft hover:shadow-soft-lg',
};

$paddingClasses = match($padding) {
    'sm' => 'p-4',
    'lg' => 'p-8',
    'none' => '',
    default => 'p-6',
};
@endphp

<div {{ $attributes->merge(['class' => "$variantClasses $paddingClasses transition-all duration-300"]) }}>
    {{ $slot }}
</div>
