@props(['name' => null, 'value' => null])

@php
    $attrs = $attributes->toArray();
    $attrs['id'] = $attrs['id'] ?? $name;
    $attrs['name'] = $name ?? $attrs['name'] ?? null;

    if ($value !== null) {
        $attrs['value'] = $value;
    }

    $attrs['class'] = trim(($attrs['class'] ?? '').' input mt-1 block w-full');
@endphp

<input {{ $attributes->merge($attrs) }}>