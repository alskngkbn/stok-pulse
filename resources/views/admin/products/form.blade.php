<!-- @php $editing = $product->exists; @endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $editing ? 'Edit Produk' : 'Tambah Produk' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-card>
                <form
                    method="POST"
                    action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}"
                    enctype="multipart/form-data"
                    class="space-y-5"
                >
                    @csrf
                    @if ($editing)
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <x-input-label for="sku" :value="$editing ? 'SKU / Barcode' : 'SKU / Barcode (kosongkan untuk otomatis)'" />
                            <x-text-input id="sku" name="sku" type="text" class="mt-1 block w-full font-mono" :value="old('sku', $product->sku)" maxlength="50" :required="$editing" />
                            <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="name" value="Nama Barang" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $product->name)" maxlength="150" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="category_id" value="Kategori" />
                            <x-select name="category_id" :options="$categories" :selected="old('category_id', $product->category_id)" placeholder="-- Pilih kategori --" class="mt-1" required />
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="unit_id" value="Satuan" />
                            <x-select name="unit_id" :options="$units" :selected="old('unit_id', $product->unit_id)" placeholder="-- Pilih satuan --" class="mt-1" required />
                            <x-input-error :messages="$errors->get('unit_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="purchase_price" value="Harga Beli (Rp)" />
                            <x-text-input id="purchase_price" name="purchase_price" type="number" min="0" step="0.01" class="mt-1 block w-full" :value="old('purchase_price', $editing ? $product->purchase_price : 0)" required />
                            <x-input-error :messages="$errors->get('purchase_price')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="selling_price" value="Harga Jual (Rp)" />
                            <x-text-input id="selling_price" name="selling_price" type="number" min="0" step="0.01" class="mt-1 block w-full" :value="old('selling_price', $editing ? $product->selling_price : 0)" required />
                            <x-input-error :messages="$errors->get('selling_price')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="min_stock" value="Stok Minimum (batas peringatan)" />
                            <x-text-input id="min_stock" name="min_stock" type="number" min="0" step="1" class="mt-1 block w-full" :value="old('min_stock', $editing ? $product->min_stock : 5)" required />
                            <x-input-error :messages="$errors->get('min_stock')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="location" value="Lokasi Rak / Bin (opsional)" />
                            <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location', $product->location)" maxlength="50" placeholder="mis. Rak A-02" />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        @if ($editing)
                            <div>
                                <x-input-label value="Stok Saat Ini" />
                                <div class="mt-1 rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-sm">
                                    <span class="font-semibold">{{ number_format($product->stock, 0, ',', '.') }}</span>
                                    <div class="text-xs text-gray-500">
                                        Tidak bisa diubah di sini. Gunakan Stok Masuk / Keluar, atau
                                        <a href="{{ route('admin.stock.adjust', ['product' => $product->id]) }}" class="text-indigo-600 hover:underline">Stock Opname</a>.
                                    </div>
                                </div>
                            </div>
                        @else
                            <div>
                                <x-input-label for="initial_stock" value="Stok Awal (opsional)" />
                                <x-text-input id="initial_stock" name="initial_stock" type="number" min="0" step="1" class="mt-1 block w-full" :value="old('initial_stock', 0)" />
                                <p class="mt-1 text-xs text-gray-500">Dicatat sebagai transaksi Stok Masuk "Stok awal produk".</p>
                                <x-input-error :messages="$errors->get('initial_stock')" class="mt-2" />
                            </div>
                        @endif

                        <div class="sm:col-span-2">
                            <x-input-label for="image" value="Foto Barang (opsional, maks. 2 MB)" />
                            @if ($editing && $product->image_url)
                                <img src="{{ $product->image_url }}" alt="Foto saat ini" class="mt-2 h-24 w-24 rounded-md border border-gray-200 object-cover">
                            @endif
                            <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp" class="mt-2 block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium hover:file:bg-gray-200">
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <x-btn type="submit">Simpan</x-btn>
                        <x-btn :href="$editing ? route('products.show', $product) : route('products.index')" variant="secondary">Batal</x-btn>
                    </div>
                </form>
            </x-card>

            @if ($editing)
                <x-card title="Hapus Produk">
                    <p class="text-sm text-gray-600">
                        Produk dihapus secara <em>soft delete</em>: riwayat mutasinya tetap tersimpan. Produk hanya bisa dihapus saat stoknya 0.
                    </p>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="mt-4"
                          onsubmit="return confirm('Hapus produk {{ e($product->name) }}?')">
                        @csrf
                        @method('DELETE')
                        <x-btn type="submit" variant="danger">Hapus Produk</x-btn>
                    </form>
                </x-card>
            @endif
        </div>
    </div>
</x-app-layout> -->
