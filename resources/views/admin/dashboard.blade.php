@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
    @php
        $today = now()->format('l, j F Y');

        $movements = collect($masukTerbaru)
            ->map(fn ($m) => ['type' => 'in', 'at' => $m->tanggal_masuk, 'barang' => $m->barang, 'qty' => $m->jumlah, 'user' => $m->user])
            ->concat(
                collect($keluarTerbaru)->map(fn ($m) => ['type' => 'out', 'at' => $m->tanggal_keluar, 'barang' => $m->barang, 'qty' => $m->jumlah, 'user' => $m->user])
            )
            ->sortByDesc('at')
            ->take(6);
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="eyebrow">Overview · {{ $today }}</p>
            <h1 class="page-title mt-1">Dashboard</h1>
            <p class="page-desc">
                Welcome back, <span class="font-semibold text-slate-800 dark:text-slate-100">{{ Auth::user()->nama_lengkap }}</span>.
                Here is how the warehouse looks right now.
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('stock.in') }}" class="stock-in-btn inline-flex min-h-11 items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-700 shadow-sm transition hover:bg-emerald-100 focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 ">
                <x-icon name="bx-plus" class="h-4 w-4 shrink-0" />
                Stock In
            </a>
            <a href="{{ route('stock.out') }}" class="btn-primary min-h-11">
                <x-icon name="bx-arrow-from-bottom" class="h-4 w-4 shrink-0" />
                Stock Out
            </a>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-kpi-card label="Total Products" :value="number_format($stats['total_barang'])" hint="Active SKUs in the catalogue" icon="bx-boxes" tone="brand" />
        <x-kpi-card label="Physical Stock" :value="number_format($stats['total_stok'])" hint="Total units on hand" icon="bx-archive" tone="success" />
        <x-kpi-card label="Staff" :value="number_format($stats['total_pegawai'])" hint="Warehouse team members" icon="bx-group" tone="neutral" />
        <x-kpi-card label="Categories" :value="number_format($stats['total_kategori'])" hint="Product groupings" icon="bx-shapes-1" tone="warning" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="card min-w-0 overflow-hidden lg:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Recent stock movements</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Latest inbound and outbound entries</p>
                </div>
                <a href="{{ route('stock.history') }}" class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap text-sm font-semibold text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300">
                    View all
                    <x-icon name="bx-arrow-right" class="h-3.5 w-3.5 shrink-0" />
                </a>
            </div>

            @if ($movements->isEmpty())
                <div class="px-5 py-14 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                        <x-icon name="bx-history" class="h-5 w-5" />
                    </span>
                    <p class="mt-3 text-sm font-semibold text-slate-800 dark:text-slate-100">No movements yet</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Record your first stock in or out to see activity here.</p>
                    <div class="mt-4 flex justify-center gap-3">
                        <a href="{{ route('stock.in') }}" class="btn-outline-success btn-sm dark:border-emerald-500/40 dark:bg-emerald-500/10 dark:text-emerald-300 dark:hover:bg-emerald-500/20">Stock In</a>
                        <a href="{{ route('stock.out') }}" class="btn-primary btn-sm">Stock Out</a>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="table-base min-w-[680px]">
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
                            @foreach ($movements as $row)
                                <tr>
                                    <td class="pl-5 whitespace-nowrap align-top">
                                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100">{{ $row['at']->format('d M Y') }}</p>
                                        <p class="text-xs tabular-nums text-slate-500 dark:text-slate-400">{{ $row['at']->format('H:i') }}</p>
                                    </td>
                                    <td class="align-top">
                                        <p class="font-medium text-slate-900 dark:text-slate-100">{{ $row['barang']->nama_barang ?? '-' }}</p>
                                        <p class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $row['barang']->kode_barang ?? '' }}</p>
                                    </td>
                                    <td class="whitespace-nowrap text-right font-semibold tabular-nums align-top {{ $row['type'] === 'in' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                        {{ $row['type'] === 'in' ? '+' : '-' }}{{ number_format($row['qty']) }}
                                    </td>
                                    <td class="align-top">
                                        @if ($row['type'] === 'in')
                                            <span class="badge badge-success">Stock in</span>
                                        @else
                                            <span class="badge badge-danger">Stock out</span>
                                        @endif
                                    </td>
                                    <td class="pr-5 align-top">
                                        @php
                                            $recorded = (string) ($row['user']->nama_lengkap ?? '-');
                                            $recordedRole = (($row['user'] ?? null)?->role === 'admin') ? 'Admin' : 'Pegawai Gudang';
                                            if (preg_match('/^(.*?)\s*\(([^)]+)\)$/', $recorded, $matches)) {
                                                $recorded = $matches[1];
                                                $recordedRole = $matches[2];
                                            }
                                        @endphp
                                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100">{{ $recorded }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $recordedRole }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card min-w-0 overflow-hidden lg:col-span-4">
            <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Needs restock</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Products at or below the low-stock threshold</p>
            </div>

            @if ($stokMenipis->isEmpty())
                <div class="px-5 py-14 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                        <x-icon name="bx-check-circle" class="h-5 w-5" />
                    </span>
                    <p class="mt-3 text-sm font-semibold text-slate-800 dark:text-slate-100">All good</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Nothing is running low right now.</p>
                </div>
            @else
                <ul class="divide-y divide-slate-200 dark:divide-slate-800">
                    @foreach ($stokMenipis as $item)
                        @php
                            $words = preg_split('/\s+/', trim((string) $item->nama_barang)) ?: [];
                            $initials = mb_strtoupper(substr((string) ($words[0] ?? ''), 0, 1));
                            if (isset($words[1])) {
                                $initials .= mb_strtoupper(substr((string) $words[1], 0, 1));
                            }
                            $stock = (int) $item->stok_aktual;
                            $badgeClass = $stock === 0 ? 'badge-danger' : ($stock <= 5 ? 'badge-warning' : 'badge-success');
                            $badgeLabel = $stock === 0 ? 'Out of stock' : ($stock <= 5 ? $stock . ' left' : 'In stock');
                        @endphp
                        <li class="flex flex-wrap items-start gap-x-3 gap-y-2 px-5 py-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-slate-100 text-xs font-bold text-slate-600 dark:bg-slate-800 dark:text-slate-300" title="{{ $item->nama_barang }}">
                                {{ $initials !== '' ? $initials : '?' }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-900 dark:text-slate-100" title="{{ $item->nama_barang }}">{{ $item->nama_barang }}</p>
                                <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $item->kategori->nama_kategori ?? 'Uncategorised' }}</p>
                                <div class="mt-1.5">
                                    <span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                                </div>
                            </div>
                            <a href="{{ route('stock.in', ['barang_id' => $item->id]) }}" class="inline-flex w-full min-h-11 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-brand-50 px-3 text-xs font-semibold text-brand-700 xl:w-auto xl:self-center transition hover:bg-brand-100 focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 dark:bg-brand-500/10 dark:text-brand-300 dark:hover:bg-brand-500/20 dark:focus-visible:ring-offset-slate-900">
                                Restock
                                <x-icon name="bx-arrow-right" class="h-3.5 w-3.5 shrink-0" />
                            </a>
                        </li>
                    @endforeach
                </ul>
                <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">
                    <a href="{{ route('stock.history') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300">
                        View all history
                        <x-icon name="bx-arrow-right" class="h-3.5 w-3.5 shrink-0" />
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection