@props(['class' => ''])

<button
    type="button"
    data-theme-toggle
    aria-label="Ganti tema terang atau gelap"
    title="Ganti tema"
    {{ $attributes->merge(['class' => 'theme-toggle ' . $class]) }}
>
    <i class="ti ti-sun text-lg text-amber-500 dark:hidden" aria-hidden="true"></i>
    <i class="ti ti-moon text-lg text-cyan-300 hidden dark:block" aria-hidden="true"></i>
</button>
