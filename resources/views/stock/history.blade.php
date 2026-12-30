@extends('layouts.main')

@section('title', 'Stock History')

@section('content')
    @php
        $tabs = [
            'semua' => ['All movements', $allMutasi->count()],
            'masuk' => ['Stock in', $masukList->count()],
            'keluar' => ['Stock out', $keluarList->count()],
        ];
        $query = array_filter([
            'barang_id' => $barangId,
            'user_id' => $userId,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ], fn ($v) => filled($v));
    @endphp

    <div class="mb-6">
        <h1 class="page-title mt-1">Stock history</h1>
        <p class="page-desc">Every inbound and outbound movement, with who recorded it and why.</p>
    </div>

    <form method="GET" action="{{ route('stock.history') }}" class="mb-4 space-y-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <input type="hidden" name="tab" value="{{ $tab }}">

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="barang_id" class="label">Product</label>
                <select name="barang_id" id="barang_id" class="input">
                    <option value="">All products</option>
                    @foreach($barangList as $b)
                        <option value="{{ $b->id }}" {{ $barangId == $b->id ? 'selected' : '' }}>
                            [{{ $b->kode_barang }}] {{ $b->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="user_id" class="label">Recorded by</label>
                <select name="user_id" id="user_id" class="input">
                    <option value="">Everyone</option>
                    @foreach($userList as $u)
                        <option value="{{ $u->id }}" {{ $userId == $u->id ? 'selected' : '' }}>
                            {{ $u->nama_lengkap }} ({{ ucfirst($u->role) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="start_date" class="label">From date</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="input">
            </div>

            <div>
                <label for="end_date" class="label">To date</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="input">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary flex-1">
                    Apply filters
                </button>
                <a href="{{ route('stock.history') }}" class="btn-secondary" title="Reset filters">Reset</a>
            </div>
        </div>
    </form>

    <div class="mb-4 flex flex-wrap gap-1.5" role="tablist" aria-label="Movement type">
        @foreach ($tabs as $key => [$label, $count])
            @php $active = $tab === $key; @endphp
            <a href="{{ route('stock.history', array_merge($query, ['tab' => $key])) }}"
               class="inline-flex h-10 items-center gap-1.5 rounded-full border border-slate-200 px-4 text-sm font-medium transition {{ $active ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-white text-slate-600 hover:bg-slate-100 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                {{ $label }}
                <span class="{{ $active ? 'text-white/70 dark:text-slate-500' : 'text-slate-400' }}">{{ number_format($count) }}</span>
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="table-base">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Type</th>
                        <th>Product</th>
                        <th class="text-right">Quantity</th>
                        <th>Recorded by</th>
                        <th class="pr-5">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($tab == 'semua')
                        @forelse ($allMutasi as $m)
                            <tr>
                                <td class="whitespace-nowrap align-top text-slate-500 dark:text-slate-400">
                                    <p class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ \Carbon\Carbon::parse($m['tanggal'])->format('d M Y') }}</p>
                                    <p class="text-xs tabular-nums">{{ \Carbon\Carbon::parse($m['tanggal'])->format('H:i') }}</p>
                                </td>
                                <td>
                                    <span class="badge {{ $m['jenis'] === 'masuk' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-500/30' : 'bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-300 dark:ring-red-500/30' }}">
                                        {{ $m['jenis'] === 'masuk' ? 'Stock in' : 'Stock out' }}
                                    </span>
                                </td>
                                <td class="pr-5">
                                    <p class="font-medium text-slate-800 dark:text-slate-100">{{ $m['barang']->nama_barang ?? '-' }}</p>
                                    <p class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $m['barang']->kode_barang ?? '' }} · {{ $m['barang']->kategori->nama_kategori ?? '-' }}</p>
                                </td>
                                <td class="text-right font-semibold tabular-nums {{ $m['jenis'] === 'masuk' ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $m['jenis'] === 'masuk' ? '+' : '-' }}{{ number_format($m['jumlah']) }}
                                </td>
                                <td class="pr-5 text-slate-600 dark:text-slate-300">{{ $m['user']->nama_lengkap ?? '-' }}</td>
                                <td class="pr-5 text-sm text-slate-500 dark:text-slate-400">{{ $m['keterangan_tujuan'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-16 text-center text-sm text-slate-500 dark:text-slate-400">No movements match these filters.</td></tr>
                        @endforelse
                    @elseif ($tab == 'masuk')
                        @forelse ($masukList as $m)
                            <tr>
                                <td class="whitespace-nowrap align-top text-slate-500 dark:text-slate-400">
                                    <p class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ $m->tanggal_masuk->format('d M Y') }}</p>
                                    <p class="text-xs tabular-nums">{{ $m->tanggal_masuk->format('H:i') }}</p>
                                </td>
                                <td>
                                    <span class="badge bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-500/30">Stock in</span>
                                </td>
                                <td class="pr-5">
                                    <p class="font-medium text-slate-800 dark:text-slate-100">{{ $m->barang->nama_barang ?? '-' }}</p>
                                    <p class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $m->barang->kode_barang ?? '' }} · {{ $m->barang->kategori->nama_kategori ?? '-' }}</p>
                                </td>
                                <td class="text-right font-semibold tabular-nums text-emerald-600 dark:text-emerald-400">+{{ number_format($m->jumlah) }}</td>
                                <td class="pr-5 text-slate-600 dark:text-slate-300">{{ $m->user->nama_lengkap ?? '-' }}</td>
                                <td class="pr-5 text-sm text-slate-500 dark:text-slate-400">{{ $m->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-16 text-center text-sm text-slate-500 dark:text-slate-400">No stock-in movements match these filters.</td></tr>
                        @endforelse
                    @else
                        @forelse ($keluarList as $k)
                            <tr>
                                <td class="whitespace-nowrap align-top text-slate-500 dark:text-slate-400">
                                    <p class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ $k->tanggal_keluar->format('d M Y') }}</p>
                                    <p class="text-xs tabular-nums">{{ $k->tanggal_keluar->format('H:i') }}</p>
                                </td>
                                <td>
                                    <span class="badge bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-300 dark:ring-red-500/30">Stock out</span>
                                </td>
                                <td class="pr-5">
                                    <p class="font-medium text-slate-800 dark:text-slate-100">{{ $k->barang->nama_barang ?? '-' }}</p>
                                    <p class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $k->barang->kode_barang ?? '' }} · {{ $k->barang->kategori->nama_kategori ?? '-' }}</p>
                                </td>
                                <td class="text-right font-semibold tabular-nums text-red-600 dark:text-red-400">-{{ number_format($k->jumlah) }}</td>
                                <td class="pr-5 text-slate-600 dark:text-slate-300">{{ $k->user->nama_lengkap ?? '-' }}</td>
                                <td class="pr-5 text-sm text-slate-500 dark:text-slate-400">{{ $k->tujuan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-16 text-center text-sm text-slate-500 dark:text-slate-400">No stock-out movements match these filters.</td></tr>
                        @endforelse
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection