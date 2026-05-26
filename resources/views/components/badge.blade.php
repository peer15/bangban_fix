@props([
    'variant' => 'default', // default, primary, success, warning, danger, info
    'size' => 'md', // sm, md, lg
])

@php
$variantClasses = match($variant) {
    'primary' => 'bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 border border-cyan-500/40 dark:border-cyan-400/40',
    'success' => 'bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 border border-emerald-500/40 dark:border-emerald-400/40',
    'warning' => 'bg-amber-500/20 text-amber-600 dark:text-amber-400 border border-amber-500/40 dark:border-amber-400/40',
    'danger' => 'bg-red-500/20 text-red-600 dark:text-red-400 border border-red-500/40 dark:border-red-400/40',
    'info' => 'bg-purple-500/20 text-purple-600 dark:text-purple-400 border border-purple-500/40 dark:border-purple-400/40',
    default => 'bg-slate-500/15 text-slate-700 dark:text-slate-300 border border-slate-500/30 dark:border-slate-400/30',
};

$sizeClasses = match($size) {
    'sm' => 'px-2 py-0.5 text-xs',
    'lg' => 'px-4 py-1.5 text-sm',
    default => 'px-3 py-1 text-xs',
};
@endphp

<span {{ $attributes->merge(['class' => "badge-modern $variantClasses $sizeClasses"]) }}>
    {{ $slot }}
</span>
