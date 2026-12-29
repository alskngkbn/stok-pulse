@props(['active' => false, 'href' => null])

<a href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'flex items-center rounded-lg px-3 py-2 text-base font-medium transition outline-none focus-visible:ring-2 focus-visible:ring-brand-500 '
            . ($active
                ? 'bg-slate-100 text-slate-900 dark:bg-slate-800 dark:text-slate-100'
                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white',
            ),
    ]) }}>
    {{ $slot }}
</a>