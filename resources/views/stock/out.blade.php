@extends('layouts.main')

@section('title', 'Record Stock Out')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-5">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200">
                <x-icon name="bx-undo" class="h-4 w-4" />
                Back to dashboard
            </a>
            <div class="mt-2 flex items-start gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400">
                    <x-icon name="bx-arrow-up" class="h-5 w-5" />
                </span>
                <div>
                                    <p class="eyebrow">Transactions · Stock out</p>
                                    <h1 class="page-title mt-1">Record stock out</h1>
                                    <p class="page-desc">Log items leaving the warehouse. You cannot issue more than is on hand.</p>
                                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('stock.out.store') }}" class="space-y-6">
            @csrf

            <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-sm font-semibold">Product details</h2>

                <div class="mt-4 space-y-4">
                    <div>
                        <label for="id_barang" class="label">Product <span class="text-red-500">*</span></label>
                        <select name="id_barang" id="id_barang" required onchange="updateStockPreview()"
                                class="input {{ $errors->has('id_barang') ? 'input-error' : '' }}">
                            <option value="">Select a product</option>
                            @foreach($barangList as $b)
                                <option value="{{ $b->id }}"
                                        data-stok="{{ $b->stok_aktual }}"
                                        data-kategori="{{ $b->kategori->nama_kategori ?? '-' }}"
                                        {{ (old('id_barang') == $b->id || (isset($selectedId) && $selectedId == $b->id)) ? 'selected' : '' }}>
                                    [{{ $b->kode_barang }}] {{ $b->nama_barang }} (On hand: {{ $b->stok_aktual }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_barang')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="stock-preview" class="hidden rounded-lg border border-slate-200 bg-slate-50 p-3.5 dark:border-slate-800 dark:bg-slate-800/50">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                            <div class="text-slate-600 dark:text-slate-300">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Category:</span>
                                <strong id="preview-kategori" class="font-medium text-slate-800 dark:text-slate-100">-</strong>
                            </div>
                            <div class="text-slate-600 dark:text-slate-300">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Available now:</span>
                                <strong id="preview-current-stock" class="font-semibold tabular-nums text-red-600 dark:text-red-400">0</strong>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="tanggal_keluar" class="label">Date and time <span class="text-red-500">*</span></label>
                            <input type="datetime-local" name="tanggal_keluar" id="tanggal_keluar"
                                   value="{{ old('tanggal_keluar', now()->format('Y-m-d\TH:i')) }}" required
                                   class="input {{ $errors->has('tanggal_keluar') ? 'input-error' : '' }}">
                            @error('tanggal_keluar')
                                <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="jumlah" class="label">Quantity issued <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" name="jumlah" id="jumlah" min="1" value="{{ old('jumlah', 1) }}" required
                                       oninput="validateQty()"
                                       class="input tabular-nums {{ $errors->has('jumlah') ? 'input-error' : '' }}">
                                <span class="pointer-events-none absolute inset-y-0 end-3 grid place-items-center text-xs font-medium text-slate-400">units</span>
                            </div>
                            @error('jumlah')
                                <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                            <p id="qty-warning" class="mt-1.5 hidden text-xs font-medium text-red-600 dark:text-red-400">
                                That is more than the available stock.
                            </p>
                        </div>
                    </div>

                    <div>
                        <label for="tujuan" class="label">Reason / destination <span class="text-slate-400">(optional)</span></label>
                        <input type="text" name="tujuan" id="tujuan" value="{{ old('tujuan') }}"
                               placeholder="e.g. Sales, damaged goods, transfer to another branch"
                               class="input {{ $errors->has('tujuan') ? 'input-error' : '' }}">
                        @error('tujuan')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">Why the stock is leaving, or who received it.</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2">
                <a href="{{ route('dashboard') }}" class="btn-secondary">Cancel</a>
                <button type="submit" id="btn-submit" class="btn-danger">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                    Save stock out
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function updateStockPreview() {
            const select = document.getElementById('id_barang');
            const selected = select.options[select.selectedIndex];
            const preview = document.getElementById('stock-preview');
            const current = document.getElementById('preview-current-stock');

            if (select.value) {
                preview.classList.remove('hidden');
                preview.classList.add('flex');
                document.getElementById('preview-kategori').innerText = selected.getAttribute('data-kategori');
                current.innerText = selected.getAttribute('data-stok') + ' units';
                validateQty();
            } else {
                preview.classList.add('hidden');
                preview.classList.remove('flex');
            }
        }

        function validateQty() {
            const select = document.getElementById('id_barang');
            const selected = select.options[select.selectedIndex];
            const qtyInput = document.getElementById('jumlah');
            const warning = document.getElementById('qty-warning');
            const submitBtn = document.getElementById('btn-submit');

            if (!select.value) return;

            const maxStock = parseInt(selected.getAttribute('data-stok'), 10) || 0;
            const enteredQty = parseInt(qtyInput.value, 10) || 0;

            if (enteredQty > maxStock) {
                warning.classList.remove('hidden');
                qtyInput.classList.add('input-error');
                if (submitBtn) submitBtn.disabled = true;
            } else {
                warning.classList.add('hidden');
                qtyInput.classList.remove('input-error');
                if (submitBtn) submitBtn.disabled = false;
            }
        }

        document.addEventListener('DOMContentLoaded', updateStockPreview);
    </script>
    @endpush
@endsection