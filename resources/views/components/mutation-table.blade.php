@props(['mutations', 'showProduct' => true, 'showUser' => true])

@php
    $columns = 7 + ($showProduct ? 1 : 0) + ($showUser ? 1 : 0);
    $th = 'px-3 py-2 text-left text-xs font-semibold text-gray-500';
@endphp

<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="{{ $th }}">Tanggal</th>
                <th class="{{ $th }}">Kode</th>
                @if ($showProduct)<th class="{{ $th }}">Produk</th>@endif
                @if ($showUser)<th class="{{ $th }}">Oleh</th>@endif
                <th class="{{ $th }}">Tipe</th>
                <th class="{{ $th }} text-right">Jumlah</th>
                <th class="{{ $th }} text-right">Stok</th>
                <th class="{{ $th }}">Alasan</th>
                <th class="{{ $th }}">Ref / Supplier</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($mutations as $m)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 whitespace-nowrap align-top">
                        <p class="text-sm font-medium text-gray-700">{{ $m->transaction_date->format('d/m/Y') }}</p>
                        <p class="text-xs tabular-nums text-gray-500">{{ $m->created_at->format('H:i') }}</p>
                    </td>
                    <td class="px-3 py-2 whitespace-nowrap font-mono text-xs">{{ $m->transaction_code }}</td>

                    @if ($showProduct)
                        <td class="px-3 py-2">
                            @if ($m->product->trashed())
                                {{ $m->product->name }} <span class="text-xs text-gray-400">(dihapus)</span>
                            @else
                                <a href="{{ route('products.show', $m->product) }}" class="text-brand-600 hover:underline">{{ $m->product->name }}</a>
                            @endif
                            <div class="text-xs text-gray-400">{{ $m->product->sku }}</div>
                        </td>
                    @endif

                    @if ($showUser)
                        <td class="px-3 py-2 whitespace-nowrap">{{ $m->user->name }}</td>
                    @endif

                    <td class="px-3 py-2">
                        @if ($m->type === 'in')
                            <span class="inline-flex rounded-full bg-teal-100 px-2 py-0.5 text-xs font-medium text-teal-800">Masuk</span>
                        @else
                            <span class="inline-flex rounded-full bg-orange-100 px-2 py-0.5 text-xs font-medium text-orange-800">Keluar</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 text-right whitespace-nowrap font-semibold {{ $m->type === 'in' ? 'text-teal-700' : 'text-orange-700' }}">
                        {{ $m->type === 'in' ? '+' : '-' }}{{ number_format($m->quantity, 0, ',', '.') }}
                    </td>
                    <td class="px-3 py-2 text-right whitespace-nowrap text-gray-600">
                        {{ number_format($m->stock_before, 0, ',', '.') }} &rarr; {{ number_format($m->stock_after, 0, ',', '.') }}
                    </td>
                    <td class="px-3 py-2">
                        {{ $m->reason_label }}
                        @if ($m->note)
                            <div class="text-xs text-gray-400 max-w-xs truncate" title="{{ $m->note }}">{{ $m->note }}</div>
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        {{ $m->reference_number ?: '-' }}
                        @if ($m->supplier)
                            <div class="text-xs text-gray-400">{{ $m->supplier }}</div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $columns }}" class="px-3 py-8 text-center text-gray-400">Belum ada data mutasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
