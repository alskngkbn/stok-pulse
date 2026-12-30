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
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Simbol</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Jumlah Produk</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($units as $unit)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $unit->name }}</td>
                                <td class="px-4 py-3 font-mono text-xs">{{ $unit->symbol }}</td>
                                <td class="px-4 py-3 text-right">{{ $unit->products_count }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.units.edit', $unit) }}" class="grid h-10 w-10 place-items-center rounded-lg text-brand-600 hover:bg-brand-50 hover:text-brand-700 dark:text-brand-400 dark:hover:bg-brand-500/10 dark:hover:text-brand-300" title="Edit satuan">
                                            <x-icon name="bx-edit" class="h-4 w-4 shrink-0" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.units.destroy', $unit) }}" class="inline"
                                              onsubmit="return confirm('Hapus satuan {{ e($unit->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="grid h-10 w-10 place-items-center rounded-lg text-brand-600 hover:bg-brand-50 hover:text-brand-700 dark:text-brand-400 dark:hover:bg-brand-500/10 dark:hover:text-brand-300" title="Hapus satuan">
                                                <x-icon name="bx-trash" class="h-4 w-4 shrink-0" />
                                            </button>
                                        </form>
                                    </div>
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
