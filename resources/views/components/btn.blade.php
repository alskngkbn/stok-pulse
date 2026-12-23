@props(['href' => null, 'variant' => 'primary', 'type' => 'button'])

@php
    $base = 'inline-flex items-center px-4 py-2 border rounded-md font-semibold text-xs uppercase tracking-widest transition ease-in-out duration-150 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50';

    $styles = [
        'primary' => 'bg-gray-800 border-transparent text-white hover:bg-gray-700',
        'secondary' => 'bg-white border-gray-300 text-gray-700 shadow-sm hover:bg-gray-50',
        'danger' => 'bg-red-600 border-transparent text-white hover:bg-red-500',
        'success' => 'bg-green-600 border-transparent text-white hover:bg-green-500',
        'warning' => 'bg-amber-500 border-transparent text-white hover:bg-amber-400',
    ];

    $classes = $base.' '.($styles[$variant] ?? $styles['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
