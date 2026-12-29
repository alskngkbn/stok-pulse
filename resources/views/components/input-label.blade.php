@props(['for' => null, 'value' => null])

<label @if ($for) for="{{ $for }}" @endif
       class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">
    {{ $value }}
</label>