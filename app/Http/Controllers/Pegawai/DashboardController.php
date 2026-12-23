<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $userId = Auth::id();

        $stats = [
            'total_barang' => Barang::count(),
            'my_masuk_count' => BarangMasuk::where('id_user', $userId)->count(),
            'my_masuk_qty' => (int) BarangMasuk::where('id_user', $userId)->sum('jumlah'),
            'my_keluar_count' => BarangKeluar::where('id_user', $userId)->count(),
            'my_keluar_qty' => (int) BarangKeluar::where('id_user', $userId)->sum('jumlah'),
        ];

        // Barang stok kritis
        $stokMenipis = Barang::with('kategori')
            ->where('stok_aktual', '<=', 5)
            ->orderBy('stok_aktual', 'asc')
            ->limit(5)
            ->get();

        // 5 Transaksi terakhir oleh pegawai ini
        $myMasuk = BarangMasuk::with('barang')
            ->where('id_user', $userId)
            ->latest('id')
            ->limit(5)
            ->get();

        $myKeluar = BarangKeluar::with('barang')
            ->where('id_user', $userId)
            ->latest('id')
            ->limit(5)
            ->get();

        return view('pegawai.dashboard', compact('stats', 'stokMenipis', 'myMasuk', 'myKeluar'));
    }
}
