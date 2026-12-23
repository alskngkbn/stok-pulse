@php $isAdmin = auth()->user()->isAdmin(); @endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Produk</h2>
            @if ($isAdmin)
                <x-btn :href="route('admin.products.create')">+ Tambah Produk</x-btn>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <x-card>
                <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 gap-3 md:grid-cols-5">
                    <div class="md:col-span-2">
                        <x-text-input type="text" name="q" :value="request('q')" placeholder="Cari nama atau SKU..." class="block w-full" />
                    </div>
                    <x-select name="category" :options="$categories" :selected="request('category')" placeholder="Semua kategori" />
                    <x-select
                        name="stock"
                        :options="['low' => 'Stok menipis', 'out' => 'Stok habis']"
                        :selected="request('stock')"
                        placeholder="Semua stok"
                    />
                    <div class="flex gap-2">
                        <x-btn type="submit">Filter</x-btn>
                        <x-btn :href="route('products.index')" variant="secondary">Reset</x-btn>
                    </div>
                </form>
            </x-card>

            <x-card flush>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                @foreach (['SKU', 'Nama', 'Kategori', 'Harga Beli', 'Harga Jual', 'Stok', 'Lokasi'] as $h)
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 {{ in_array($h, ['Harga Beli', 'Harga Jual', 'Stok']) ? 'text-right' : '' }}">{{ $h }}</th>
                                @endforeach
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($products as $p)
                                <tr class="{{ $p->stock <= 0 ? 'bg-red-50' : ($p->isLowStock() ? 'bg-yellow-50' : '') }}">
                                    <td class="px-4 py-3 font-mono text-xs">{{ $p->sku }}</td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('products.show', $p) }}" class="font-medium text-indigo-600 hover:underline">{{ $p->name }}</a>
                                    </td>
                                    <td class="px-4 py-3">{{ $p->category->name }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">Rp {{ number_format($p->purchase_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">Rp {{ number_format($p->selling_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <span class="font-semibold">{{ number_format($p->stock, 0, ',', '.') }}</span> {{ $p->unit->symbol }}
                                        @if ($p->stock <= 0)
                                            <div class="text-xs font-semibold text-red-700">Habis</div>
                                        @elseif ($p->isLowStock())
                                            <div class="text-xs font-semibold text-yellow-700">Menipis (min {{ $p->min_stock }})</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ $p->location ?: '-' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right space-x-2">
                                        <a href="{{ route('stock.in', ['product' => $p->id]) }}" class="text-xs font-medium text-teal-700 hover:underline">Masuk</a>
                                        <a href="{{ route('stock.out', ['product' => $p->id]) }}" class="text-xs font-medium text-orange-700 hover:underline">Keluar</a>
                                        @if ($isAdmin)
                                            <a href="{{ route('admin.products.edit', $p) }}" class="text-xs font-medium text-gray-700 hover:underline">Edit</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-gray-400">Produk tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>

            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>
