<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
        {
            $sort = $request->query('sort', 'nama_barang');
            $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

            $sortable = [
                'kode_barang' => 'barang.kode_barang',
                'nama_barang' => 'barang.nama_barang',
                'kategori' => 'kategori.nama_kategori',
                'stok_aktual' => 'barang.stok_aktual',
                'status' => 'barang.stok_aktual',
            ];

            if (! array_key_exists($sort, $sortable)) {
                $sort = 'nama_barang';
            }

            $query = Barang::with('kategori');

            if ($sort === 'kategori') {
                $query->join('kategori', 'kategori.id', '=', 'barang.id_kategori')
                    ->orderBy('kategori.nama_kategori', $dir);
            } else {
                $query->orderBy($sortable[$sort], $dir);
            }

            $barangList = $query->paginate(10)->withQueryString();

            $stats = [
                'total_barang' => Barang::count(),
                'low_stock' => Barang::where('stok_aktual', '>', 0)->where('stok_aktual', '<=', 5)->count(),
                'out_of_stock' => Barang::where('stok_aktual', 0)->count(),
                'total_kategori' => Kategori::count(),
            ];

            return view('admin.barang.index', compact('barangList', 'stats', 'sort', 'dir'));
        }

    public function create(): View
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        // Rekomendasi auto-generate kode barang
        $lastId = Barang::max('id') ?? 0;
        $suggestedCode = 'BRG-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        return view('admin.barang.form', [
            'barang' => new Barang(['kode_barang' => $suggestedCode, 'stok_aktual' => 0]),
            'kategoriList' => $kategoriList,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', 'unique:barang,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'id_kategori' => ['required', 'integer', 'exists:kategori,id'],
            'stok_aktual' => ['required', 'integer', 'min:0'],
        ], [
            'kode_barang.required' => 'Product code is required.',
            'kode_barang.unique' => 'This product code is already in use.',
            'nama_barang.required' => 'Product name is required.',
            'id_kategori.required' => 'Please select a product category.',
            'id_kategori.exists' => 'The selected category is not valid.',
            'stok_aktual.min' => 'Stock cannot be negative.',
        ]);

        Barang::create($validated);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Barang $barang): View
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('admin.barang.form', [
            'barang' => $barang,
            'kategoriList' => $kategoriList,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', 'unique:barang,kode_barang,' . $barang->id],
            'nama_barang' => ['required', 'string', 'max:150'],
            'id_kategori' => ['required', 'integer', 'exists:kategori,id'],
            'stok_aktual' => ['required', 'integer', 'min:0'],
        ], [
            'kode_barang.required' => 'Product code is required.',
            'kode_barang.unique' => 'This product code is already in use.',
            'nama_barang.required' => 'Product name is required.',
            'id_kategori.required' => 'Please select a product category.',
            'id_kategori.exists' => 'The selected category is not valid.',
            'stok_aktual.min' => 'Stock cannot be negative.',
        ]);

        $barang->update($validated);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        // Cek relasi transaksi
        if ($barang->barangMasuk()->exists() || $barang->barangKeluar()->exists()) {
            return back()->with('error', 'This product cannot be deleted because it has stock movement history.');
        }

        $barang->delete();

        return redirect()->route('admin.barang.index')
            ->with('success', 'Product deleted successfully.');
    }
}
