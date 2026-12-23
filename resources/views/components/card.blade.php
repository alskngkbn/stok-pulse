@props(['title' => null, 'flush' => false])

<div {{ $attributes->merge(['class' => 'bg-white shadow-sm sm:rounded-lg']) }}>
    @if ($title || isset($actions))
        <div class="flex items-center justify-between gap-3 px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">{{ $title }}</h3>
            @isset($actions)
                <div class="flex items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    <div class="{{ $flush ? '' : 'p-6' }}">
        {{ $slot }}
    </div>
</div>
