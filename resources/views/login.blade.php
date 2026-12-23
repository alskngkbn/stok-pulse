@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card card-custom p-4">
            <h3 class="text-center mb-4">Login Aplikasi</h3>
            
            <form action="/login" method="POST">
                <!-- @csrf (Gunakan ini jika di dalam Laravel) -->
                
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan Email" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
                
                <div class="text-center mt-3">
                    <small>Belum punya akun? <a href="/register">Daftar di sini</a></small>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection