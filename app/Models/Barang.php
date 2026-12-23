<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'kode_barang',
        'nama_barang',
        'stok_aktual',
    ];

    protected function casts(): array
    {
        return [
            'id_kategori' => 'integer',
            'stok_aktual' => 'integer',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class, 'id_barang');
    }

    public function barangKeluar(): HasMany
    {
        return $this->hasMany(BarangKeluar::class, 'id_barang');
    }

    /**
     * Scope untuk barang yang stoknya menipis (<= 5).
     */
    public function scopeLowStock($query, int $threshold = 5)
    {
        return $query->where('stok_aktual', '<=', $threshold);
    }
}
