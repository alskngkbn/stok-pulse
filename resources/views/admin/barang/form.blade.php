@extends('layouts.main')

@section('title', $isEdit ? 'Edit Product' : 'Create Product')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-5">
            <a href="{{ route('admin.barang.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7" /></svg>
                Back to products
            </a>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight">{{ $isEdit ? 'Edit product' : 'Create product' }}</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                {{ $isEdit ? 'Update the details below. Stock levels are changed through stock in/out.' : 'Add a new item to the catalogue.' }}
            </p>
        </div>

        <form method="POST" action="{{ $isEdit ? route('admin.barang.update', $barang->id) : route('admin.barang.store') }}" class="space-y-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-sm font-semibold">Details</h2>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="kode_barang" class="label">SKU / Product code</label>
                        <input type="text" name="kode_barang" id="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}"
                               required autofocus class="input font-mono {{ $errors->has('kode_barang') ? 'input-error' : '' }}">
                        @error('kode_barang')<p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="id_kategori" class="label">Category</label>
                        <select name="id_kategori" id="id_kategori" required class="input {{ $errors->has('id_kategori') ? 'input-error' : '' }}">
                            <option value="">Select a category</option>
                            @foreach($kategoriList as $k)
                                <option value="{{ $k->id }}" {{ old('id_kategori', $barang->id_kategori) == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('id_kategori')<p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="nama_barang" class="label">Product name</label>
                        <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}"
                               required class="input {{ $errors->has('nama_barang') ? 'input-error' : '' }}">
                        @error('nama_barang')<p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="stok_aktual" class="label">Current stock</label>
                        <input type="number" name="stok_aktual" id="stok_aktual" min="0" value="{{ old('stok_aktual', $barang->stok_aktual ?? 0) }}"
                               required class="input tabular-nums {{ $errors->has('stok_aktual') ? 'input-error' : '' }}">
                        @error('stok_aktual')<p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                        <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">Physical units on hand. Use stock in/out for day-to-day changes.</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.barang.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                    {{ $isEdit ? 'Save changes' : 'Create product' }}
                </button>
            </div>
        </form>
    </div>
@endsection