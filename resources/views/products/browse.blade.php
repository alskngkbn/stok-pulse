@extends('layouts.main')

@section('title', 'Catalog')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Product catalog</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Check availability and record movements for any item.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('stock.in') }}" class="btn-success">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14" /></svg>
                Stock In
            </a>
            <a href="{{ route('stock.out') }}" class="btn btn-danger">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7" /></svg>
                Stock Out
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('barang.browse') }}" class="mb-5 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:flex-row sm:items-end dark:border-slate-800 dark:bg-slate-900">
        <div class="flex-1">
            <label for="search" class="label">Search</label>
            <input type="text" name="search" id="search" value="{{ $search }}" placeholder="Search by name or SKU" class="input">
        </div>
        <div class="sm:w-64">
            <label for="kategori_id" class="label">Category</label>
            <select name="kategori_id" id="kategori_id" class="input">
                <option value="">All categories</option>
                @foreach($kategoriList as $k)
                    <option value="{{ $k->id }}" {{ $kategoriId == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">Filter</button>
            @if($search || $kategoriId)
                <a href="{{ route('barang.browse') }}" class="btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse($barangList as $b)
            <div class="flex flex-col rounded-xl border border-slate-200 bg-white p-5 transition hover:shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-start justify-between gap-2">
                    <span class="badge bg-slate-100 font-mono text-slate-600 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">{{ $b->kode_barang }}</span>
                    <span class="badge bg-slate-100 text-slate-500 ring-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:ring-slate-700">{{ $b->kategori->nama_kategori ?? '-' }}</span>
                </div>

                <h2 class="mt-3 flex-1 text-base font-semibold leading-snug text-slate-800 dark:text-slate-100">{{ $b->nama_barang }}</h2>

                <div class="mt-4 border-t border-slate-200 pt-3 dark:border-slate-800">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-500 dark:text-slate-400">On hand</span>
                        @if($b->stok_aktual == 0)
                            <span class="badge bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-300 dark:ring-red-500/30">Out of stock</span>
                        @elseif($b->stok_aktual <= 5)
                            <span class="badge bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-500/30">{{ $b->stok_aktual }} units</span>
                        @else
                            <span class="badge bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-500/30">{{ $b->stok_aktual }} units</span>
                        @endif
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <a href="{{ route('stock.in', ['barang_id' => $b->id]) }}" class="btn-secondary btn-sm">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14" /></svg>
                            In
                        </a>
                        <a href="{{ route('stock.out', ['barang_id' => $b->id]) }}" class="btn-secondary btn-sm">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 19V5M5 12l7-7 7 7" /></svg>
                            Out
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-slate-300 px-6 py-16 text-center dark:border-slate-700">
                <p class="text-sm font-medium text-slate-700 dark:text-slate-200">No products match this search</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Try a different keyword or category.</p>
                <a href="{{ route('barang.browse') }}" class="btn-secondary mt-4 btn-sm">Clear filters</a>
            </div>
        @endforelse
    </div>

    @if ($barangList->hasPages())
        <div class="mt-5 flex items-center justify-between">
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Showing {{ $barangList->first() ?? 0 }}–{{ $barangList->last() }} of {{ $barangList->total() }}
            </p>
            <div class="flex items-center gap-1">{{ $barangList->links() }}</div>
        </div>
    @endif
@endsection