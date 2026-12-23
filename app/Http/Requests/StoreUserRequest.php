<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Membuat akun PEGAWAI saja. Field `role` dilarang total: kalau ada di request
 * (termasuk "admin"), validasi gagal. Controller wajib set role = 'pegawai' sendiri:
 *
 *   User::create([...$request->validated(), 'role' => User::ROLE_PEGAWAI]);
 */
class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'password' => ['required', 'string', Password::min(8)->letters()->numbers()],
            'is_active' => ['sometimes', 'boolean'],

            'role' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email sudah terdaftar.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka, +, -, spasi, dan tanda kurung.',
            'role.prohibited' => 'Role cannot be set from this form. New accounts are always staff.',
        ];
    }
}
