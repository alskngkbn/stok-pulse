<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StokMasukController extends Controller
{
    public function create(Request $request): View
    {
        $selectedId = $request->query('barang_id');
        $barangList = Barang::with('kategori')->orderBy('nama_barang')->get();

        return view('stock.in', compact('barangList', 'selectedId'));
    }

    public function store(Request $request, StockService $stockService): RedirectResponse
    {
        $validated = $request->validate([
            'id_barang' => ['required', 'integer', 'exists:barang,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_masuk' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'id_barang.required' => 'Please select a product.',
            'id_barang.exists' => 'The selected product is not valid.',
            'jumlah.required' => 'Incoming quantity is required.',
            'jumlah.min' => 'Incoming quantity must be at least 1.',
            'tanggal_masuk.required' => 'Incoming date is required.',
            'tanggal_masuk.date' => 'The date format is invalid.',
        ]);

        $stockService->tambahStok(
            id_barang: (int) $validated['id_barang'],
            jumlah: (int) $validated['jumlah'],
            id_user: Auth::id(),
            tanggal_masuk: $validated['tanggal_masuk'],
            keterangan: $validated['keterangan'] ?? null
        );

        return redirect()->route('stock.history')
            ->with('success', 'Stock in recorded. Product stock has been increased automatically.');
    }
}
