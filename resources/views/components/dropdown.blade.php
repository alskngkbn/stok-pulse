@props(['align' => 'right', 'width' => 48])

@php
    $alignment = $align === 'left' ? 'me-0 origin-top-left' : 'ms-2 origin-top-right';
    $widthClass = (int) $width === 48 ? 'w-48' : 'w-'.((int) $width);
@endphp

<div class="relative" x-data="{ open: false }">
    <div @click="open = ! open" @keydown.escape.window="open = false">
        {{ $trigger }}
    </div>

    <div x-show="open" x-transition.origin.top.right @click.outside="open = false"
        class="absolute top-full z-40 mt-2 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-lg dark:border-slate-700 dark:bg-slate-900 {{ $alignment }} {{ $widthClass }}">
        {{ $content }}
    </div>
</div>