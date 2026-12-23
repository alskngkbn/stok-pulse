<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StokKeluarController extends Controller
{
    public function create(Request $request): View
    {
        $selectedId = $request->query('barang_id');
        $barangList = Barang::with('kategori')->orderBy('nama_barang')->get();

        return view('stock.out', compact('barangList', 'selectedId'));
    }

    public function store(Request $request, StockService $stockService): RedirectResponse
    {
        $validated = $request->validate([
            'id_barang' => ['required', 'integer', 'exists:barang,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_keluar' => ['required', 'date'],
            'tujuan' => ['nullable', 'string', 'max:255'],
        ], [
            'id_barang.required' => 'Please select a product.',
            'id_barang.exists' => 'The selected product is not valid.',
            'jumlah.required' => 'Outgoing quantity is required.',
            'jumlah.min' => 'Outgoing quantity must be at least 1.',
            'tanggal_keluar.required' => 'Outgoing date is required.',
            'tanggal_keluar.date' => 'The date format is invalid.',
        ]);

        $stockService->kurangStok(
            id_barang: (int) $validated['id_barang'],
            jumlah: (int) $validated['jumlah'],
            id_user: Auth::id(),
            tanggal_keluar: $validated['tanggal_keluar'],
            tujuan: $validated['tujuan'] ?? null
        );

        return redirect()->route('stock.history')
            ->with('success', 'Stock out recorded. Product stock has been reduced automatically.');
    }
}
