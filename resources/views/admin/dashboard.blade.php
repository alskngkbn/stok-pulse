@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
    @php
        $isAdmin = auth()->user()->isAdmin();
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-lg font-semibold tracking-tight">Dashboard</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Welcome back, <span class="font-semibold text-slate-700 dark:text-slate-200">{{ Auth::user()->nama_lengkap }}</span>. Here is how the warehouse looks right now.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('stock.in') }}" class="btn-secondary">
                <x-icon name="plus" class="h-4 w-4" />
                Stock In
            </a>
            <a href="{{ route('stock.out') }}" class="btn-primary">
                <x-icon name="arrow-from-bottom" class="h-4 w-4" />
                Stock Out
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Total Products</p>
                    <p class="mt-2 text-3xl font-semibold tabular-nums">{{ number_format($stats['total_barang']) }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Active SKUs in the catalogue</p>
                </div>
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                    <x-icon name="shapes-1" class="h-5 w-5" />
                </span>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Physical Stock</p>
                    <p class="mt-2 text-3xl font-semibold tabular-nums">{{ number_format($stats['total_stok']) }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Total units on hand</p>
                </div>
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                    <x-icon name="arrows-from-bottom" class="h-5 w-5" />
                </span>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Staff</p>
                    <p class="mt-2 text-3xl font-semibold tabular-nums">{{ number_format($stats['total_pegawai']) }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Warehouse team members</p>
                </div>
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                    <x-icon name="group" class="h-5 w-5" />
                </span>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Categories</p>
                    <p class="mt-2 text-3xl font-semibold tabular-nums">{{ number_format($stats['total_kategori']) }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Product groupings</p>
                </div>
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                    <x-icon name="grid-search" class="h-5 w-5" />
                </span>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <div>
                    <h2 class="text-sm font-semibold">Recent stock movements</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Latest inbound and outbound entries</p>
                </div>
                <a href="{{ route('stock.history') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-500 dark:text-brand-400">View all</a>
            </div>

            @if ($masukTerbaru->isEmpty() && $keluarTerbaru->isEmpty())
                <div class="px-5 py-12 text-center">
                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300">No movements yet</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Record your first stock in or out to see activity here.</p>
                    <div class="mt-4 flex justify-center gap-2">
                        <a href="{{ route('stock.in') }}" class="btn-secondary btn-sm">Stock In</a>
                        <a href="{{ route('stock.out') }}" class="btn-secondary btn-sm">Stock Out</a>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="table-base">
                        <thead>
                            <tr>
                                <th class="pl-5">Time</th>
                                <th>Product</th>
                                <th class="text-right">Quantity</th>
                                <th>Type</th>
                                <th class="pr-5">Recorded by</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (collect($masukTerbaru)->map(fn ($m) => ['type' => 'in', 'at' => $m->tanggal_masuk, 'barang' => $m->barang, 'qty' => $m->jumlah, 'user' => $m->user])->concat(collect($keluarTerbaru)->map(fn ($m) => ['type' => 'out', 'at' => $m->tanggal_keluar, 'barang' => $m->barang, 'qty' => $m->jumlah, 'user' => $m->user]))->sortByDesc('at')->take(6) as $row)
                                <tr>
                                    <td class="pl-5 text-slate-500 dark:text-slate-400">{{ $row['at']->format('d M Y, H:i') }}</td>
                                    <td>
                                        <p class="font-medium text-slate-800 dark:text-slate-100">{{ $row['barang']->nama_barang ?? '-' }}</p>
                                        <p class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $row['barang']->kode_barang ?? '' }}</p>
                                    </td>
                                    <td class="text-right font-semibold tabular-nums {{ $row['type'] === 'in' ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                                        {{ $row['type'] === 'in' ? '+' : '-' }}{{ number_format($row['qty']) }}
                                    </td>
                                    <td>
                                        <span class="badge {{ $row['type'] === 'in' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300' : 'bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-300' }}">
                                            {{ $row['type'] === 'in' ? 'Stock in' : 'Stock out' }}
                                        </span>
                                    </td>
                                    <td class="pr-5 text-slate-500 dark:text-slate-400">{{ $row['user']->nama_lengkap ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h2 class="text-sm font-semibold">Needs restock</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Products at or below the low-stock threshold</p>
            </div>

            @if ($stokMenipis->isEmpty())
                <div class="px-5 py-12 text-center">
                    <svg class="mx-auto h-10 w-10 text-slate-300 dark:text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                    <p class="mt-3 text-sm font-medium text-slate-600 dark:text-slate-300">All good</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Nothing is running low right now.</p>
                </div>
            @else
                <ul class="divide-y divide-slate-200 dark:divide-slate-800">
                    @foreach ($stokMenipis as $item)
                        <li class="flex items-center gap-3 px-5 py-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-slate-100 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                {{ mb_strtoupper(mb_substr($item->kode_barang, 0, 2)) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-800 dark:text-slate-100">{{ $item->nama_barang }}</p>
                                <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $item->kategori->nama_kategori ?? 'Uncategorised' }}</p>
                            </div>
                            <div class="text-end">
                                <span class="badge {{ $item->stok_aktual === 0 ? 'bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-300' : 'bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300' }}">
                                    {{ $item->stok_aktual === 0 ? 'Out of stock' : $item->stok_aktual.' left' }}
                                </span>
                                <a href="{{ route('stock.in', ['barang_id' => $item->id]) }}" class="mt-1.5 block text-xs font-semibold text-brand-600 hover:text-brand-500 dark:text-brand-400">Restock</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection