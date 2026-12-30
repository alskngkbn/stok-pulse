@php $isAdmin = auth()->user()->isAdmin(); @endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $product->name }}</h2>
            <div class="flex gap-2">
                <x-btn :href="route('stock.in', ['product' => $product->id])" variant="secondary">Stok Masuk</x-btn>
                <x-btn :href="route('stock.out', ['product' => $product->id])" variant="primary">Stok Keluar</x-btn>
                @if ($isAdmin)
                    <x-btn :href="route('admin.stock.adjust', ['product' => $product->id])" variant="secondary">Opname</x-btn>
                    <x-btn :href="route('admin.products.edit', $product)" variant="secondary">Edit</x-btn>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <x-card title="Detail Produk" class="lg:col-span-2">
                    <div class="flex flex-col gap-6 sm:flex-row">
                        @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-40 w-40 rounded-md border border-gray-200 object-cover">
                        @endif

                        <dl class="grid flex-1 grid-cols-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                            <div><dt class="text-gray-500">SKU / Barcode</dt><dd class="font-mono">{{ $product->sku }}</dd></div>
                            <div><dt class="text-gray-500">Kategori</dt><dd>{{ $product->category->name }}</dd></div>
                            <div><dt class="text-gray-500">Satuan</dt><dd>{{ $product->unit->name }} ({{ $product->unit->symbol }})</dd></div>
                            <div><dt class="text-gray-500">Lokasi Rak</dt><dd>{{ $product->location ?: '-' }}</dd></div>
                            <div><dt class="text-gray-500">Harga Beli</dt><dd>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</dd></div>
                            <div><dt class="text-gray-500">Harga Jual</dt><dd>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</dd></div>
                        </dl>
                    </div>
                </x-card>

                <x-stat-card
                    label="Stok Saat Ini"
                    :value="number_format($product->stock, 0, ',', '.').' '.$product->unit->symbol"
                    :hint="'Stok minimum: '.$product->min_stock"
                    :tone="$product->stock <= 0 ? 'danger' : ($product->isLowStock() ? 'warning' : 'default')"
                />
            </div>

            <x-card title="Riwayat Mutasi Produk Ini">
                <x-mutation-table :mutations="$mutations" :show-product="false" />
            </x-card>

            {{ $mutations->links() }}
        </div>
    </div>
</x-app-layout>
