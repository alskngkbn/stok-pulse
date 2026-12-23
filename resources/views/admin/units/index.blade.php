<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Satuan Barang</h2>
            <x-btn :href="route('admin.units.create')">+ Tambah Satuan</x-btn>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-card flush>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Simbol</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Jumlah Produk</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($units as $unit)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $unit->name }}</td>
                                <td class="px-4 py-3 font-mono text-xs">{{ $unit->symbol }}</td>
                                <td class="px-4 py-3 text-right">{{ $unit->products_count }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-right space-x-3">
                                    <a href="{{ route('admin.units.edit', $unit) }}" class="text-xs font-medium text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.units.destroy', $unit) }}" class="inline"
                                          onsubmit="return confirm('Hapus satuan {{ e($unit->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada satuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </x-card>

            {{ $units->links() }}
        </div>
    </div>
</x-app-layout>
