@props(['messages' => null])

@if ($messages)
    @php
        $attrs = $attributes->toArray();
        $attrs['class'] = trim(($attrs['class'] ?? '').' mt-1.5 text-xs text-rose-600 dark:text-rose-400');
        $error = is_array($messages) ? implode(' ', array_filter((array) $messages)) : $messages;
    @endphp
    <p {{ $attributes->merge($attrs) }}>{{ $error }}</p>
@endif