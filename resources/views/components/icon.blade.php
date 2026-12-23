@props(['name', 'class' => 'w-5 h-5'])

@php
    $path = resource_path("svg/{$name}.svg");
    $svg = file_exists($path) ? file_get_contents($path) : '';
    // Menyisipkan class Tailwind langsung ke tag <svg>
    $svg = preg_replace('/<svg\b([^>]*)>/i', '<svg class="' . e($class) . '" $1>', $svg, 1);
@endphp

{!! $svg !!}