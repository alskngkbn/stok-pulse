<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $pegawaiList = User::where('role', User::ROLE_PEGAWAI)
            ->withCount(['barangMasuk', 'barangKeluar'])
            ->orderBy('nama_lengkap')
            ->get();

        return view('admin.users.index', compact('admin', 'pegawaiList'));
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'nama_lengkap.required' => 'Full name is required.',
            'email.required' => 'The email is required.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.required' => 'The password is required.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);

        // Dipaksa hanya bisa membuat akun Pegawai (Admin Tunggal terjaga)
        User::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_PEGAWAI,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Staff account created successfully.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $rules = [
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email,' . $user->id],
        ];

        if ($request->filled('password')) {
            $rules['password'] = ['min:6'];
        }

        $validated = $request->validate($rules, [
            'nama_lengkap.required' => 'Full name is required.',
            'email.required' => 'The email is required.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.min' => 'New password must be at least 6 characters.',
        ]);

        $updateData = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')
            ->with('success', 'Account updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        // Proteksi mutlak admin tunggal
        if ($user->isAdmin()) {
            return back()->with('error', 'The primary admin account cannot be deleted.');
        }

        // Cek apakah pegawai memiliki riwayat transaksi masuk/keluar
        if ($user->barangMasuk()->exists() || $user->barangKeluar()->exists()) {
            return back()->with('error', 'This staff member cannot be deleted because they have stock movement history.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Staff account deleted successfully.');
    }
}
