<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    /**
     * Menambah stok barang (Inbound) secara aman dengan database transaction dan row locking.
     */
    public function tambahStok(int $id_barang, int $jumlah, int $id_user, string $tanggal_masuk, ?string $keterangan = null): BarangMasuk
    {
        if ($jumlah <= 0) {
            throw ValidationException::withMessages([
                'jumlah' => 'Incoming quantity must be greater than 0.',
            ]);
        }

        return DB::transaction(function () use ($id_barang, $jumlah, $id_user, $tanggal_masuk, $keterangan) {
            // Lock baris barang untuk mencegah race condition
            $barang = Barang::where('id', $id_barang)->lockForUpdate()->firstOrFail();

            // Tambah stok aktual
            $barang->stok_aktual = (int) $barang->stok_aktual + $jumlah;
            $barang->save();

            // Catat ke tabel barang_masuk
            return BarangMasuk::create([
                'id_barang' => $id_barang,
                'id_user' => $id_user,
                'tanggal_masuk' => $tanggal_masuk,
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
            ]);
        });
    }

    /**
     * Mengurangi stok barang (Outbound) dengan validasi anti-stok minus dan row locking.
     */
    public function kurangStok(int $id_barang, int $jumlah, int $id_user, string $tanggal_keluar, ?string $tujuan = null): BarangKeluar
    {
        if ($jumlah <= 0) {
            throw ValidationException::withMessages([
                'jumlah' => 'Outgoing quantity must be greater than 0.',
            ]);
        }

        return DB::transaction(function () use ($id_barang, $jumlah, $id_user, $tanggal_keluar, $tujuan) {
            // Lock baris barang untuk mencegah race condition
            $barang = Barang::where('id', $id_barang)->lockForUpdate()->firstOrFail();

            // Cek ketersediaan stok aktual
            if ($barang->stok_aktual < $jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok barang '{$barang->nama_barang}' tidak mencukupi! Sisa stok saat ini hanya {$barang->stok_aktual}.",
                ]);
            }

            // Kurangi stok aktual
            $barang->stok_aktual = (int) $barang->stok_aktual - $jumlah;
            $barang->save();

            // Catat ke tabel barang_keluar
            return BarangKeluar::create([
                'id_barang' => $id_barang,
                'id_user' => $id_user,
                'tanggal_keluar' => $tanggal_keluar,
                'jumlah' => $jumlah,
                'tujuan' => $tujuan,
            ]);
        });
    }
}
