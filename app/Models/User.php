<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use LogicException;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    public $timestamps = false;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PEGAWAI = 'pegawai';

    protected $fillable = [
        'nama_lengkap',
        'role',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Disable remember_token column query as it is not in db_stokbarang.users.
     */
    public function getRememberTokenName(): string
    {
        return '';
    }

    /**
     * Accessor & Mutator to support $user->name everywhere.
     */
    public function getNameAttribute(): ?string
    {
        return $this->nama_lengkap;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['nama_lengkap'] = $value;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPegawai(): bool
    {
        return $this->role === self::ROLE_PEGAWAI;
    }

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class, 'id_user');
    }

    public function barangKeluar(): HasMany
    {
        return $this->hasMany(BarangKeluar::class, 'id_user');
    }

    /**
     * Aturan Bisnis Admin Tunggal:
     * - Hanya boleh ada 1 akun admin di sistem.
     * - Admin tunggal tidak boleh dihapus atau diturunkan rolenya.
     */
    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if ($user->role === self::ROLE_ADMIN) {
                $hasAdmin = static::where('role', self::ROLE_ADMIN)->exists();
                if ($hasAdmin) {
                    throw new LogicException('Sistem hanya memperbolehkan 1 akun Admin tunggal.');
                }
            }
        });

        static::updating(function (User $user) {
            if ($user->getOriginal('role') === self::ROLE_ADMIN && $user->role !== self::ROLE_ADMIN) {
                throw new LogicException('The admin role cannot be changed.');
            }
        });

        static::deleting(function (User $user) {
            if ($user->role === self::ROLE_ADMIN) {
                throw new LogicException('The single admin account cannot be deleted.');
            }
        });
    }
}
