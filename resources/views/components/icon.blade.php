@props(['name', 'class' => 'h-5 w-5'])

@php
    $path = resource_path("svg/{$name}.svg");
    $svg = file_exists($path) ? file_get_contents($path) : '';

    // Icons never shrink below their intrinsic size inside flex/grid parents.
    $classes = str_contains($class, 'shrink-0') ? $class : trim($class . ' shrink-0');

    // Boxicons ship their paths without fill="currentColor"; force the inherited
    // text colour so the icon follows the surrounding text and dark mode.
    $svg = preg_replace(
        '/<svg\b([^>]*)>/i',
        '<svg fill="currentColor" aria-hidden="true" focusable="false" class="' . e($classes) . '" $1>',
        $svg,
        1
    );
@endphp

{!! $svg !!}