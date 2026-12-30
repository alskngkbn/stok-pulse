@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-custom p-4">
            <h3 class="text-center mb-4">Input Data Pegawai Baru</h3>
            
            <form action="/pegawai/store" method="POST">
                <!-- @csrf -->
                
                <div class="mb-3">
                    <label class="form-label">Nama Pegawai</label>
                    <input type="text" name="nama_pegawai" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat domisili" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="no_tlfn" class="form-control" placeholder="Contoh: 08123456789" required>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <a href="/pegawai" class="btn btn-secondary">
                        <x-icon name="bx-undo" class="h-4 w-4 shrink-0" />
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">Simpan Data Pegawai</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection