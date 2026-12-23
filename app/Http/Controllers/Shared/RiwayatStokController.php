<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatStokController extends Controller
{
    public function __invoke(Request $request): View
    {
        $tab = $request->query('tab', 'semua'); // 'semua', 'masuk', 'keluar'
        $barangId = $request->query('barang_id');
        $userId = $request->query('user_id');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        // Query Barang Masuk
        $queryMasuk = BarangMasuk::with(['barang.kategori', 'user']);
        if ($barangId) {
            $queryMasuk->where('id_barang', $barangId);
        }
        if ($userId) {
            $queryMasuk->where('id_user', $userId);
        }
        if ($startDate) {
            $queryMasuk->whereDate('tanggal_masuk', '>=', $startDate);
        }
        if ($endDate) {
            $queryMasuk->whereDate('tanggal_masuk', '<=', $endDate);
        }

        // Query Barang Keluar
        $queryKeluar = BarangKeluar::with(['barang.kategori', 'user']);
        if ($barangId) {
            $queryKeluar->where('id_barang', $barangId);
        }
        if ($userId) {
            $queryKeluar->where('id_user', $userId);
        }
        if ($startDate) {
            $queryKeluar->whereDate('tanggal_keluar', '>=', $startDate);
        }
        if ($endDate) {
            $queryKeluar->whereDate('tanggal_keluar', '<=', $endDate);
        }

        $masukList = $queryMasuk->latest('tanggal_masuk')->get();
        $keluarList = $queryKeluar->latest('tanggal_keluar')->get();

        // Gabungkan untuk tab 'semua'
        $allMutasi = collect();

        foreach ($masukList as $m) {
            $allMutasi->push([
                'id' => $m->id,
                'jenis' => 'masuk',
                'tanggal' => $m->tanggal_masuk,
                'barang' => $m->barang,
                'user' => $m->user,
                'jumlah' => $m->jumlah,
                'keterangan_tujuan' => $m->keterangan ?? '-',
            ]);
        }

        foreach ($keluarList as $k) {
            $allMutasi->push([
                'id' => $k->id,
                'jenis' => 'keluar',
                'tanggal' => $k->tanggal_keluar,
                'barang' => $k->barang,
                'user' => $k->user,
                'jumlah' => $k->jumlah,
                'keterangan_tujuan' => $k->tujuan ?? '-',
            ]);
        }

        $allMutasi = $allMutasi->sortByDesc('tanggal')->values();

        $barangList = Barang::orderBy('nama_barang')->get();
        $userList = User::orderBy('nama_lengkap')->get();

        return view('stock.history', compact(
            'tab',
            'barangId',
            'userId',
            'startDate',
            'endDate',
            'allMutasi',
            'masukList',
            'keluarList',
            'barangList',
            'userList'
        ));
    }
}
