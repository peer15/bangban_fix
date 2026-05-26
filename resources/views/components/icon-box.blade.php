@props([
    'icon',
    'color' => 'cyan',
    'size' => 'md',
    'rounded' => 'xl',
])

@php
    $sizeClasses = match ($size) {
        'xs' => 'w-8 h-8 text-base',
        'sm' => 'w-10 h-10 text-lg',
        'md' => 'w-14 h-14 text-2xl',
        'lg' => 'w-16 h-16 text-3xl',
        'xl' => 'w-20 h-20 text-4xl',
        default => 'w-12 h-12 text-xl',
    };
    $colorClasses = match ($color) {
        'cyan' => 'bg-cyan-500/15 text-cyan-600 dark:text-cyan-400 ring-1 ring-cyan-500/25',
        'orange' => 'bg-orange-500/15 text-orange-600 dark:text-orange-400 ring-1 ring-orange-500/25',
        'blue' => 'bg-blue-500/15 text-blue-600 dark:text-blue-400 ring-1 ring-blue-500/25',
        'emerald' => 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 ring-1 ring-emerald-500/25',
        'amber' => 'bg-amber-500/15 text-amber-600 dark:text-amber-400 ring-1 ring-amber-500/25',
        'red' => 'bg-red-500/15 text-red-600 dark:text-red-400 ring-1 ring-red-500/25',
        'violet' => 'bg-violet-500/15 text-violet-600 dark:text-violet-400 ring-1 ring-violet-500/25',
        'rose' => 'bg-rose-500/15 text-rose-600 dark:text-rose-400 ring-1 ring-rose-500/25',
        'slate' => 'bg-slate-500/15 text-slate-600 dark:text-slate-400 ring-1 ring-slate-500/25',
        default => 'bg-cyan-500/15 text-cyan-600 dark:text-cyan-400 ring-1 ring-cyan-500/25',
    };
    $roundedClass = match ($rounded) {
        'full' => 'rounded-full',
        'lg' => 'rounded-xl',
        'md' => 'rounded-lg',
        default => 'rounded-xl',
    };
@endphp

<div {{ $attributes->merge(['class' => "inline-flex items-center justify-center shrink-0 {$roundedClass} {$sizeClasses} {$colorClasses}"]) }}>
    <i class="ti ti-{{ $icon }}"></i>
</div>
