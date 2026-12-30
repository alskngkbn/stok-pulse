@props(['column', 'label', 'sort', 'dir'])

@php
    $active = $sort === $column;
    $ascActive = $active && strtolower((string) $dir) === 'asc';
    $descActive = $active && strtolower((string) $dir) === 'desc';
    $isSorted = $ascActive || $descActive;

    $nextDir = $ascActive ? 'desc' : 'asc';
    $nextDirLabel = $nextDir === 'asc' ? 'ascending' : 'descending';

    $query = array_merge(request()->query(), ['page' => 1]);
    $sortUrl = route('admin.barang.index', array_merge($query, ['sort' => $column, 'dir' => $nextDir]));

    $ariaSort = $ascActive ? 'ascending' : ($descActive ? 'descending' : 'none');
    $iconName = $descActive ? 'bx-arrow-down-up' : 'bx-arrow-up-down';

    $iconClass = 'inline-flex h-10 w-10 items-center justify-center rounded-md transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900';
    $inactiveIconClass = 'text-brand-600 hover:bg-brand-500/10 hover:text-brand-700 dark:text-brand-400 dark:hover:bg-brand-400/10 dark:hover:text-brand-300';
    $activeIconClass = 'bg-brand-500/10 text-brand-600 dark:bg-brand-400/15 dark:text-brand-400';
@endphp

<th scope="col" aria-sort="{{ $ariaSort }}" class="whitespace-nowrap">
    <div class="flex items-center gap-1">
        <span>{{ $label }}</span>
        <a
            href="{{ $sortUrl }}"
            class="{{ $iconClass }} {{ $isSorted ? $activeIconClass : $inactiveIconClass }}"
            title="Sort {{ $label }} {{ $nextDirLabel }}"
            aria-label="Sort {{ $label }} {{ $nextDirLabel }}"
        >
            <x-icon :name="$iconName" class="h-3.5 w-3.5 shrink-0" />
        </a>
    </div>
</th>
