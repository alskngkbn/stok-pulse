@extends('layouts.main')

@section('title', 'Products')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-lg font-semibold tracking-tight">Products</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Manage your catalogue and keep stock levels accurate.</p>
        </div>
        <a href="{{ route('admin.barang.create') }}" class="btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            Add Product
        </a>
    </div>

    <form method="GET" action="{{ route('admin.barang.index') }}" class="mb-4 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:flex-row sm:items-end dark:border-slate-800 dark:bg-slate-900">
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
            <button type="submit" class="btn-primary">
                <x-icon name="filter" class="h-4 w-4" />
                Filter
            </button>
            @if($search || $kategoriId)
                <a href="{{ route('admin.barang.index') }}" class="btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="table-base">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangList as $b)
                        <tr>
                            <td class="pr-5">
                                <span class="badge bg-slate-100 font-mono text-slate-700 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">{{ $b->kode_barang }}</span>
                            </td>
                            <td class="pr-5">
                                <p class="font-medium text-slate-800 dark:text-slate-100">{{ $b->nama_barang }}</p>
                            </td>
                            <td class="pr-5">
                                <span class="badge bg-slate-100 text-slate-600 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">{{ $b->kategori->nama_kategori ?? '-' }}</span>
                            </td>
                            <td class="pr-5">
                                @if($b->stok_aktual == 0)
                                    <span class="badge bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-300 dark:ring-red-500/30">Out of stock</span>
                                @elseif($b->stok_aktual <= 5)
                                    <span class="badge bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-500/30">{{ $b->stok_aktual }} left</span>
                                @else
                                    <span class="badge bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-500/30">{{ $b->stok_aktual }} units</span>
                                @endif
                            </td>
                            <td class="pr-5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('stock.in', ['barang_id' => $b->id]) }}" class="grid h-8 w-8 place-items-center rounded-lg text-slate-500 hover:bg-emerald-50 hover:text-emerald-600 dark:text-slate-400 dark:hover:bg-emerald-500/10 dark:hover:text-emerald-400" title="Stock in">
                                        <x-icon name="plus" class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('stock.out', ['barang_id' => $b->id]) }}" class="grid h-8 w-8 place-items-center rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-600 dark:text-slate-400 dark:hover:bg-red-500/10 dark:hover:text-red-400" title="Stock out">
                                        <x-icon name="arrow-from-bottom" class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('admin.barang.edit', $b->id) }}" class="grid h-8 w-8 place-items-center rounded-lg text-slate-500 hover:bg-brand-50 hover:text-brand-600 dark:text-slate-400 dark:hover:bg-brand-500/10 dark:hover:text-brand-400" title="Edit product">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </a>
                                    <form action="{{ route('admin.barang.destroy', $b->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this product? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-600 dark:text-slate-400 dark:hover:bg-red-500/10 dark:hover:text-red-400" title="Delete product">
                                            <x-icon name="trash-1" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-16 text-center">
                                <div class="mx-auto flex max-w-xs flex-col items-center">
                                    <span class="grid h-12 w-12 place-items-center rounded-full bg-slate-100 text-slate-400 dark:bg-slate-800">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8 12 3 3 8l9 5 9-5Z" /><path d="M3 8v8l9 5 9-5V8" /></svg>
                                    </span>
                                    <p class="mt-3 text-sm font-medium text-slate-700 dark:text-slate-200">No products found</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Try a different search or add a new product to get started.</p>
                                    <a href="{{ route('admin.barang.create') }}" class="btn-primary mt-4 btn-sm">Add Product</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($barangList->hasPages())
            <div class="flex items-center justify-between border-t border-slate-200 px-5 py-3 dark:border-slate-800">
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Showing {{ $barangList->first() ?? 0 }}–{{ $barangList->last() }} of {{ $barangList->total() }}
                </p>
                <div class="flex items-center gap-1">
                    {{ $barangList->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection