@props(['label', 'value', 'hint' => null, 'tone' => 'default'])

@php
    $valueClass = [
        'default' => 'text-slate-900 dark:text-slate-50',
        'warning' => 'text-amber-600 dark:text-amber-400',
        'danger' => 'text-rose-600 dark:text-rose-400',
    ][$tone] ?? 'text-slate-900 dark:text-slate-50';
@endphp

<div class="card p-5">
    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500 dark:text-slate-400">{{ $label }}</p>
    <p class="mt-2 text-[32px] font-bold leading-[1.1] tabular-nums tracking-tight {{ $valueClass }}">{{ $value }}</p>
    @if ($hint)
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ $hint }}</p>
    @endif
</div>
