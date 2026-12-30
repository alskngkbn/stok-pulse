@extends('layouts.main')

@section('title', 'Products')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0">
            <h1 class="page-title">Products</h1>
            <p class="page-desc">Manage your catalogue and keep stock levels accurate.</p>
        </div>
        <a href="{{ route('admin.barang.create') }}" class="btn-primary">
            <x-icon name="bx-plus" class="h-4 w-4 shrink-0" />
            Add Product
        </a>
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-kpi-card label="Total Products" :value="number_format($stats['total_barang'])" hint="Active SKUs in the catalogue" icon="bx-boxes" tone="brand" />
        <x-kpi-card label="Low Stock" :value="number_format($stats['low_stock'])" hint="1-5 units left" icon="bx-exclamation-triangle" tone="warning" />
        <x-kpi-card label="Out of Stock" :value="number_format($stats['out_of_stock'])" hint="Zero units available" icon="bx-x" tone="danger" />
        <x-kpi-card label="Categories" :value="number_format($stats['total_kategori'])" hint="Product groupings" icon="bx-shapes-1" tone="neutral" />
    </div>

    <div class="card mt-4 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-base min-w-[1000px]">
                <thead>
                    <tr>
                        <x-sortable-th column="kode_barang" label="Kode" :sort="$sort" :dir="$dir" />
                        <x-sortable-th column="nama_barang" label="Name" :sort="$sort" :dir="$dir" />
                        <x-sortable-th column="kategori" label="Category" :sort="$sort" :dir="$dir" />
                        <x-sortable-th column="stok_aktual" label="Stock" :sort="$sort" :dir="$dir" />
                        <x-sortable-th column="status" label="Status" :sort="$sort" :dir="$dir" />
                        <th scope="col" class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangList as $b)
                        <tr>
                            <td>
                                <span class="font-mono text-slate-700 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">{{ $b->kode_barang }}</span>
                            </td>
                            <td class="font-medium text-slate-900 dark:text-slate-100">
                                {{ $b->nama_barang }}
                            </td>
                            <td>
                                <span class="text-slate-600 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">{{ $b->kategori->nama_kategori ?? '-' }}</span>
                            </td>
                            <td class="tabular-nums">
                                <span class="font-semibold text-slate-900 dark:text-slate-100">{{ number_format($b->stok_aktual) }}</span>
                            </td>
                            <td>
                                @if ($b->stok_aktual === 0)
                                    <span class="badge badge-danger">Out of stock</span>
                                @elseif ($b->stok_aktual <= 5)
                                    <span class="badge badge-warning">Low stock</span>
                                @else
                                    <span class="badge badge-success">In stock</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="relative inline-block text-right">
                                    <button type="button"
                                        data-action-dialog="product-actions-{{ $b->id }}"
                                        aria-label="Actions for {{ $b->nama_barang }}"
                                        class="grid h-10 w-10 place-items-center rounded-lg text-brand-600 hover:bg-brand-50 hover:text-brand-700 dark:text-brand-400 dark:hover:bg-brand-500/10 dark:hover:text-brand-300">
                                        <x-icon name="bx-dots-horizontal-rounded" class="h-5 w-5 shrink-0" />
                                    </button>

                                    <dialog id="product-actions-{{ $b->id }}" class="w-[17rem] max-w-[calc(100vw-2rem)] rounded-xl border border-slate-200 bg-white p-0 dark:border-slate-700 dark:bg-slate-800">
                                        <div class="flex items-center justify-between border-b border-slate-200 px-3 py-2 dark:border-slate-700">
                                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Actions</p>
                                            <button type="button" data-dialog-close class="grid h-10 w-10 place-items-center rounded-lg text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-700" aria-label="Close actions">
                                                <x-icon name="bx-x" class="h-4 w-4" />
                                            </button>
                                        </div>

                                        <div class="flex flex-col p-1">
                                            <a href="{{ route('stock.in', ['barang_id' => $b->id]) }}" data-dialog-close class="flex h-10 items-center gap-2 rounded-lg px-3 py-0 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700 dark:text-slate-200 dark:hover:bg-brand-500/10 dark:hover:text-brand-300">
                                                <x-icon name="bx-arrow-to-bottom" class="h-4 w-4 shrink-0" />
                                                Stock In
                                            </a>
                                            <a href="{{ route('stock.out', ['barang_id' => $b->id]) }}" data-dialog-close class="flex h-10 items-center gap-2 rounded-lg px-3 py-0 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700 dark:text-slate-200 dark:hover:bg-brand-500/10 dark:hover:text-brand-300">
                                                <x-icon name="bx-arrow-from-bottom" class="h-4 w-4 shrink-0" />
                                                Stock Out
                                            </a>
                                            <a href="{{ route('admin.barang.edit', $b->id) }}" data-dialog-close class="flex h-10 items-center gap-2 rounded-lg px-3 py-0 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700 dark:text-slate-200 dark:hover:bg-brand-500/10 dark:hover:text-brand-300">
                                                <x-icon name="bx-edit" class="h-4 w-4 shrink-0" />
                                                Edit
                                            </a>
                                            <div class="my-1 h-px bg-slate-200 dark:bg-slate-700"></div>
                                            <form action="{{ route('admin.barang.destroy', $b->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" data-dialog-close class="flex h-10 w-full items-center gap-2 rounded-lg px-3 py-0 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-700 dark:text-slate-200 dark:hover:bg-brand-500/10 dark:hover:text-brand-300" onclick="return confirm('Delete this product? This cannot be undone.');">
                                                    <x-icon name="bx-trash" class="h-4 w-4 shrink-0" />
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </dialog>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-16 text-center">
                                <div class="mx-auto flex max-w-xs flex-col items-center">
                                    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                                        <x-icon name="bx-box" class="h-6 w-6" />
                                    </span>
                                    <p class="mt-3 text-sm font-semibold text-slate-800 dark:text-slate-100">No products found</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Add a product to get started.</p>
                                    <a href="{{ route('admin.barang.create') }}" class="btn-primary mt-4 btn-sm">Add Product</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($barangList->hasPages())
            <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-3 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between">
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

@push('scripts')
<script>
    (function () {
        document.addEventListener('click', function (event) {
            var trigger = event.target.closest('[data-action-dialog]');
            if (trigger) {
                var dialog = document.getElementById(trigger.getAttribute('data-action-dialog'));
                if (dialog && typeof dialog.showModal === 'function') {
                    dialog.showModal();
                }
                return;
            }

            var closer = event.target.closest('[data-dialog-close]');
            if (closer) {
                var dialog = closer.closest('dialog');
                if (dialog) dialog.close();
                return;
            }

            document.querySelectorAll('dialog[open]').forEach(function (dialog) {
                if (!event.target.closest('dialog')) dialog.close();
            });
        });

        document.querySelectorAll('dialog').forEach(function (dialog) {
            dialog.addEventListener('click', function (event) {
                if (event.target === dialog) dialog.close();
            });
        });
    })();
</script>
@endpush
