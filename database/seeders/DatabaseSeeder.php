<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Admin Tunggal
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        if (! $admin) {
            $admin = User::create([
                'nama_lengkap' => 'Administrator',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'role' => User::ROLE_ADMIN,
            ]);
        }

        // 2. Seed Pegawai Contoh
        $pegawai = User::where('email', 'pegawai@gmail.com')->first();
        if (! $pegawai) {
            $pegawai = User::create([
                'nama_lengkap' => 'Budi Santoso (Pegawai Gudang)',
                'email' => 'pegawai@gmail.com',
                'password' => Hash::make('pegawai123'),
                'role' => User::ROLE_PEGAWAI,
            ]);
        }

        // 3. Seed Kategori
        $kategoriList = [
            'Elektronik',
            'Alat Tulis Kantor',
            'Bahan Baku',
            'Konsumsi',
        ];

        $kategoriModels = [];
        foreach ($kategoriList as $namaKat) {
            $kategoriModels[$namaKat] = Kategori::firstOrCreate([
                'nama_kategori' => $namaKat,
            ]);
        }

        // 4. Seed Barang
        $barangData = [
            [
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Laptop Lenovo ThinkPad',
                'id_kategori' => $kategoriModels['Elektronik']->id,
                'stok_aktual' => 10,
            ],
            [
                'kode_barang' => 'BRG-002',
                'nama_barang' => 'Mouse Wireless Logitech',
                'id_kategori' => $kategoriModels['Elektronik']->id,
                'stok_aktual' => 4,
            ],
            [
                'kode_barang' => 'BRG-003',
                'nama_barang' => 'Kertas HVS A4 80gr',
                'id_kategori' => $kategoriModels['Alat Tulis Kantor']->id,
                'stok_aktual' => 50,
            ],
            [
                'kode_barang' => 'BRG-004',
                'nama_barang' => 'Pulpen Gel Hitam (Pack)',
                'id_kategori' => $kategoriModels['Alat Tulis Kantor']->id,
                'stok_aktual' => 2,
            ],
            [
                'kode_barang' => 'BRG-005',
                'nama_barang' => 'Tinta Printer Epson Black',
                'id_kategori' => $kategoriModels['Alat Tulis Kantor']->id,
                'stok_aktual' => 0,
            ],
        ];

        $createdBarangs = [];
        foreach ($barangData as $b) {
            $createdBarangs[$b['kode_barang']] = Barang::firstOrCreate(
                ['kode_barang' => $b['kode_barang']],
                [
                    'nama_barang' => $b['nama_barang'],
                    'id_kategori' => $b['id_kategori'],
                    'stok_aktual' => $b['stok_aktual'],
                ]
            );
        }

        // 5. Seed Riwayat Transaksi Contoh (Jika tabel masih kosong)
        if (BarangMasuk::count() === 0) {
            BarangMasuk::create([
                'id_barang' => $createdBarangs['BRG-001']->id,
                'id_user' => $admin->id,
                'tanggal_masuk' => now()->subDays(3),
                'jumlah' => 12,
                'keterangan' => 'Pengadaan stok awal Lenovo dari distributor resmi',
            ]);

            BarangMasuk::create([
                'id_barang' => $createdBarangs['BRG-003']->id,
                'id_user' => $pegawai->id,
                'tanggal_masuk' => now()->subDays(2),
                'jumlah' => 60,
                'keterangan' => 'Penerimaan stok kertas HVS',
            ]);
        }

        if (BarangKeluar::count() === 0) {
            BarangKeluar::create([
                'id_barang' => $createdBarangs['BRG-001']->id,
                'id_user' => $admin->id,
                'tanggal_keluar' => now()->subDays(1),
                'jumlah' => 2,
                'tujuan' => 'Distribusi unit ke Divisi IT',
            ]);

            BarangKeluar::create([
                'id_barang' => $createdBarangs['BRG-003']->id,
                'id_user' => $pegawai->id,
                'tanggal_keluar' => now()->subHours(5),
                'jumlah' => 10,
                'tujuan' => 'Permintaan kertas untuk Divisi Keuangan',
            ]);
        }
    }
}
