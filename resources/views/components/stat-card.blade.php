@props(['label', 'value', 'hint' => null, 'tone' => 'default'])

@php
    $valueClass = [
        'default' => 'text-gray-900',
        'warning' => 'text-amber-600',
        'danger' => 'text-red-600',
    ][$tone] ?? 'text-gray-900';
@endphp

<div class="bg-white shadow-sm sm:rounded-lg p-5">
    <div class="text-sm font-medium text-gray-500">{{ $label }}</div>
    <div class="mt-1 text-2xl font-semibold {{ $valueClass }}">{{ $value }}</div>
    @if ($hint)
        <div class="mt-1 text-xs text-gray-400">{{ $hint }}</div>
    @endif
</div>
