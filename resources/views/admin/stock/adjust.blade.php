<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Penyesuaian Stok (Stock Opname)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                Masukkan jumlah stok <strong>fisik hasil hitung</strong>. Sistem mencatat selisihnya sebagai mutasi
                masuk/keluar dengan alasan <em>Stock Opname</em>. Riwayat tidak bisa diubah, jadi pastikan angkanya benar.
            </div>

            <x-card>
                <form
                    method="POST"
                    action="{{ route('admin.stock.adjust.store') }}"
                    class="space-y-5"
                    x-data="{ product: @js($selected ? ['stock' => $selected->stock, 'unit' => $selected->unit->symbol] : null), physical: @js((string) old('physical_stock', '')) }"
                    @product-selected="product = $event.detail"
                >
                    @csrf

                    <x-product-picker :selected="$selected" autofocus />

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <x-input-label for="physical_stock" value="Stok Fisik (hasil hitung)" />
                            <x-text-input id="physical_stock" name="physical_stock" type="number" min="0" step="1" class="mt-1 block w-full" x-model="physical" required />
                            <x-input-error :messages="$errors->get('physical_stock')" class="mt-2" />

                            <p x-show="product && physical !== ''" x-cloak class="mt-1 text-sm text-gray-600">
                                Selisih terhadap sistem:
                                <span
                                    class="font-semibold"
                                    :class="Number(physical) - (product ? product.stock : 0) < 0 ? 'text-orange-700' : 'text-teal-700'"
                                    x-text="(Number(physical) - (product ? product.stock : 0) > 0 ? '+' : '') + (Number(physical) - (product ? product.stock : 0))"
                                ></span>
                            </p>
                        </div>

                        <div>
                            <x-input-label for="transaction_date" value="Tanggal Opname" />
                            <x-text-input id="transaction_date" name="transaction_date" type="date" class="mt-1 block w-full" :value="old('transaction_date', today()->toDateString())" :max="today()->toDateString()" required />
                            <x-input-error :messages="$errors->get('transaction_date')" class="mt-2" />
                        </div>

                        <div class="sm:col-span-2">
                            <x-input-label for="reference_number" value="No. Berita Acara (opsional)" />
                            <x-text-input id="reference_number" name="reference_number" type="text" class="mt-1 block w-full" :value="old('reference_number')" maxlength="100" />
                            <x-input-error :messages="$errors->get('reference_number')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="note" value="Alasan / Catatan Penyesuaian (wajib)" />
                        <x-textarea name="note" class="mt-1" required>{{ old('note') }}</x-textarea>
                        <x-input-error :messages="$errors->get('note')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-btn type="submit">Simpan Penyesuaian</x-btn>
                        <x-btn :href="route('stock.history')" variant="secondary">Batal</x-btn>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>
