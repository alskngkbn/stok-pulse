@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
    @php
        $today = now()->format('l, j F Y');
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">Warehouse · {{ $today }}</p>
            <h1 class="page-title mt-1">Warehouse Dashboard</h1>
            <p class="page-desc">
                Good to see you, <span class="font-semibold text-slate-800 dark:text-slate-100">{{ Auth::user()->nama_lengkap }}</span>.
                Record today's movements and keep stock accurate.
            </p>
        </div>
        <div class="flex flex-wrap gap-2 sm:shrink-0">
            <a href="{{ route('stock.in') }}" class="btn-success">
                <x-icon name="bx-arrow-down" class="h-4 w-4" />
                Stock In
            </a>
            <a href="{{ route('stock.out') }}" class="btn-danger">
                <x-icon name="bx-arrow-up" class="h-4 w-4" />
                Stock Out
            </a>
            <a href="{{ route('barang.browse') }}" class="btn-secondary">
                <x-icon name="bx-search" class="h-4 w-4" />
                Check Stock
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">Products in Warehouse</p>
                    <p class="mt-2 text-3xl font-semibold tabular-nums tracking-tight text-slate-900 dark:text-slate-50">{{ number_format($stats['total_barang']) }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Active SKUs</p>
                </div>
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-300">
                    <x-icon name="bx-box" class="h-5 w-5" />
                </span>
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">My Stock In</p>
                    <p class="mt-2 text-3xl font-semibold tabular-nums tracking-tight text-slate-900 dark:text-slate-50">{{ number_format($stats['my_masuk_count']) }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ number_format($stats['my_masuk_qty']) }} units received</p>
                </div>
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300">
                    <x-icon name="bx-arrow-down" class="h-5 w-5" />
                </span>
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">My Stock Out</p>
                    <p class="mt-2 text-3xl font-semibold tabular-nums tracking-tight text-slate-900 dark:text-slate-50">{{ number_format($stats['my_keluar_count']) }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ number_format($stats['my_keluar_qty']) }} units issued</p>
                </div>
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-300">
                    <x-icon name="bx-arrow-up" class="h-5 w-5" />
                </span>
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">Low Stock Alerts</p>
                    <p class="mt-2 text-3xl font-semibold tabular-nums tracking-tight text-slate-900 dark:text-slate-50">{{ $stokMenipis->count() }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">At or below the critical threshold</p>
                </div>
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300">
                    <x-icon name="bx-alert-circle" class="h-5 w-5" />
                </span>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Low stock, needs attention</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Restock before the shelf runs empty</p>
            </div>

            @if ($stokMenipis->isEmpty())
                <div class="px-5 py-14 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                        <x-icon name="bx-check-circle" class="h-5 w-5" />
                    </span>
                    <p class="mt-3 text-sm font-semibold text-slate-800 dark:text-slate-100">All good</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">No products are near the threshold.</p>
                </div>
            @else
                <ul class="divide-y divide-slate-200 dark:divide-slate-800">
                    @foreach ($stokMenipis as $item)
                        <li class="flex items-center gap-3 px-5 py-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-slate-100 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                {{ mb_strtoupper(mb_substr($item->kode_barang, 0, 2)) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-900 dark:text-slate-100">{{ $item->nama_barang }}</p>
                                <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $item->kategori->nama_kategori ?? 'Uncategorised' }}</p>
                            </div>
                            <span class="badge {{ $item->stok_aktual === 0 ? 'bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-300' : 'bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300' }}">
                                {{ $item->stok_aktual === 0 ? 'Out of stock' : $item->stok_aktual.' left' }}
                            </span>
                            <a href="{{ route('stock.in', ['barang_id' => $item->id]) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10">Restock</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Your recent activity</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Last entries you recorded</p>
            </div>

            <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
                <div>
                    <p class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-emerald-700 dark:text-emerald-400">
                        <x-icon name="bx-arrow-down" class="h-3.5 w-3.5" />
                        Stock In
                    </p>
                    <ul class="space-y-2.5">
                        @forelse ($myMasuk as $m)
                            <li class="flex items-start gap-2.5 text-sm">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-500"></span>
                                <span class="min-w-0">
                                    <span class="block truncate font-medium text-slate-900 dark:text-slate-100">{{ $m->barang->nama_barang ?? '-' }}</span>
                                    <span class="block text-xs text-slate-500 dark:text-slate-400">+{{ $m->jumlah }} · {{ $m->tanggal_masuk->format('d/m/Y H:i') }}</span>
                                </span>
                            </li>
                        @empty
                            <li class="text-sm text-slate-500 dark:text-slate-400">No stock-in entries yet.</li>
                        @endforelse
                    </ul>
                </div>
                <div>
                    <p class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-red-700 dark:text-red-400">
                        <x-icon name="bx-arrow-up" class="h-3.5 w-3.5" />
                        Stock Out
                    </p>
                    <ul class="space-y-2.5">
                        @forelse ($myKeluar as $k)
                            <li class="flex items-start gap-2.5 text-sm">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-red-500"></span>
                                <span class="min-w-0">
                                    <span class="block truncate font-medium text-slate-900 dark:text-slate-100">{{ $k->barang->nama_barang ?? '-' }}</span>
                                    <span class="block text-xs text-slate-500 dark:text-slate-400">-{{ $k->jumlah }} · {{ $k->tanggal_keluar->format('d/m/Y H:i') }}</span>
                                </span>
                            </li>
                        @empty
                            <li class="text-sm text-slate-500 dark:text-slate-400">No stock-out entries yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection