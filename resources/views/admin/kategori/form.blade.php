@extends('layouts.main')

@section('title', $isEdit ? 'Edit Category' : 'Create Category')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-5">
            <a href="{{ route('admin.kategori.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7" /></svg>
                Back to categories
            </a>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight">{{ $isEdit ? 'Edit category' : 'Create category' }}</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Names must be unique within the catalogue.</p>
        </div>

        <form method="POST" action="{{ $isEdit ? route('admin.kategori.update', $kategori->id) : route('admin.kategori.store') }}" class="space-y-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6 dark:border-slate-800 dark:bg-slate-900">
                <div>
                    <label for="nama_kategori" class="label">Category name</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                           required autofocus maxlength="100" placeholder="e.g. Electronics, Office Supplies, Groceries"
                           class="input {{ $errors->has('nama_kategori') ? 'input-error' : '' }}">
                    @error('nama_kategori')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">Used to group products in catalogues and reports.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.kategori.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                    {{ $isEdit ? 'Save changes' : 'Create category' }}
                </button>
            </div>
        </form>
    </div>
@endsection