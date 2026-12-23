<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'total_barang' => Barang::count(),
            'total_kategori' => Kategori::count(),
            'total_pegawai' => User::where('role', User::ROLE_PEGAWAI)->count(),
            'total_stok' => (int) Barang::sum('stok_aktual'),
            'total_masuk_qty' => (int) BarangMasuk::sum('jumlah'),
            'total_keluar_qty' => (int) BarangKeluar::sum('jumlah'),
        ];

        // Daftar barang dengan stok menipis (<= 5)
        $stokMenipis = Barang::with('kategori')
            ->where('stok_aktual', '<=', 5)
            ->orderBy('stok_aktual', 'asc')
            ->limit(10)
            ->get();

        // 5 Transaksi Barang Masuk Terbaru
        $masukTerbaru = BarangMasuk::with(['barang.kategori', 'user'])
            ->latest('id')
            ->limit(5)
            ->get();

        // 5 Transaksi Barang Keluar Terbaru
        $keluarTerbaru = BarangKeluar::with(['barang.kategori', 'user'])
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'stokMenipis', 'masukTerbaru', 'keluarTerbaru'));
    }
}
