@props([
    'variant' => 'primary', // primary, secondary, ghost, danger, success
    'size' => 'md', // sm, md, lg
    'icon' => null,
    'iconPosition' => 'left', // left, right
])

@php
$variantClasses = match($variant) {
    'primary' => 'btn-primary',
    'secondary' => 'btn-secondary',
    'ghost' => 'btn-ghost',
    'danger' => 'px-6 py-3 bg-gradient-to-r from-danger-500 to-danger-600 hover:from-danger-600 hover:to-danger-700 text-white font-medium rounded-xl shadow-soft hover:shadow-soft-lg transition-all duration-300 hover:scale-[1.02] active:scale-[0.98]',
    'success' => 'px-6 py-3 bg-gradient-to-r from-success-500 to-success-600 hover:from-success-600 hover:to-success-700 text-white font-medium rounded-xl shadow-soft hover:shadow-soft-lg transition-all duration-300 hover:scale-[1.02] active:scale-[0.98]',
    default => 'btn-primary',
};

$sizeClasses = match($size) {
    'sm' => 'px-4 py-2 text-sm',
    'lg' => 'px-8 py-4 text-lg',
    default => '',
};
@endphp

<button {{ $attributes->merge(['class' => "$variantClasses $sizeClasses inline-flex items-center justify-center gap-2"]) }}>
    @if($icon && $iconPosition === 'left')
        <span class="w-5 h-5">{!! $icon !!}</span>
    @endif
    
    {{ $slot }}
    
    @if($icon && $iconPosition === 'right')
        <span class="w-5 h-5">{!! $icon !!}</span>
    @endif
</button>
