<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangBrowseController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $kategoriId = $request->query('kategori_id');

        $query = Barang::with('kategori');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        if ($kategoriId) {
            $query->where('id_kategori', $kategoriId);
        }

        $barangList = $query->orderBy('nama_barang')->paginate(12)->withQueryString();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('products.browse', compact('barangList', 'kategoriList', 'search', 'kategoriId'));
    }
}
