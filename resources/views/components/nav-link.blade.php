@props(['active' => false, 'href' => null])

<a href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center rounded-md px-1 pt-1 text-sm font-medium leading-5 transition outline-none focus-visible:ring-2 focus-visible:ring-brand-500 '
            . ($active
                ? 'text-slate-900 dark:text-slate-100'
                : 'text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200'),
    ]) }}>
    {{ $slot }}
</a>