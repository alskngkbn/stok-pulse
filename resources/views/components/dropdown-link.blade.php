@props(['href' => null])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800']) }}>
    {{ $slot }}
</a>