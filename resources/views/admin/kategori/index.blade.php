@extends('layouts.main')

@section('title', 'Categories')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Categories</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Group products so stock can be filtered and reported by type.</p>
        </div>
        <a href="{{ route('admin.kategori.create') }}" class="btn-primary">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14" /></svg>
            Add Category
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="table-base">
                <thead>
                    <tr>
                        <th class="w-16">#</th>
                        <th>Name</th>
                        <th class="text-right">Products</th>
                        <th class="text-right pr-5">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $index => $item)
                        <tr>
                            <td class="pl-5 text-slate-500 dark:text-slate-400">{{ $index + 1 }}</td>
                            <td class="pr-5">
                                <div class="flex items-center gap-2.5">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-xs font-semibold text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                                        {{ mb_strtoupper(mb_substr($item->nama_kategori, 0, 2)) }}
                                    </span>
                                    <span class="font-medium text-slate-800 dark:text-slate-100">{{ $item->nama_kategori }}</span>
                                </div>
                            </td>
                            <td class="pr-5 text-right">
                                <span class="badge bg-slate-100 text-slate-600 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">{{ number_format($item->barang_count) }}</span>
                            </td>
                            <td class="pr-5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.kategori.edit', $item->id) }}" class="grid h-8 w-8 place-items-center rounded-lg text-slate-500 hover:bg-brand-50 hover:text-brand-600 dark:text-slate-400 dark:hover:bg-brand-500/10 dark:hover:text-brand-400" title="Edit category">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9" /><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" /></svg>
                                    </a>
                                    <form action="{{ route('admin.kategori.destroy', $item->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this category? It cannot be deleted while products still use it.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg text-slate-500 hover:bg-red-50 hover:text-red-600 dark:text-slate-400 dark:hover:bg-red-500/10 dark:hover:text-red-400" title="Delete category">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18" /><path d="M8 6V4h8v2" /><path d="M19 6v14H5V6" /><path d="M10 11v6M14 11v6" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-16 text-center">
                                <div class="mx-auto flex max-w-xs flex-col items-center">
                                    <span class="grid h-12 w-12 place-items-center rounded-full bg-slate-100 text-slate-400 dark:bg-slate-800">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.6 13.4 12 22l-8.6-8.6a5 5 0 0 1 0-7.1 5 5 0 0 1 7.1 0l3.2 3.2 3.2-3.2a5 5 0 0 1 7.1 7.1 5 5 0 0 1-7.1 0Z" /></svg>
                                    </span>
                                    <p class="mt-3 text-sm font-medium text-slate-700 dark:text-slate-200">No categories yet</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Create a category to organise your first product.</p>
                                    <a href="{{ route('admin.kategori.create') }}" class="btn-primary mt-4 btn-sm">Add Category</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection