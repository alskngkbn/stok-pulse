@props([
    'label' => '',
    'value' => '0',
    'hint' => null,
    'icon' => null,
    'tone' => 'brand',
])

@php
    $tones = [
        'brand' => 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-300',
        'success' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
        'neutral' => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300',
        'warning' => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
        'danger' => 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300',
    ];
    $toneClass = $tones[$tone] ?? $tones['brand'];
@endphp

<div class="card h-full p-5">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500 dark:text-slate-400">{{ $label }}</p>
            <p class="mt-2 text-3xl font-bold tabular-nums tracking-tight text-slate-900 dark:text-slate-50">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $hint }}</p>
            @endif
        </div>
        @if ($icon)
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg {{ $toneClass }}">
                <x-icon name="{{ $icon }}" class="h-5 w-5" />
            </span>
        @endif
    </div>
</div>