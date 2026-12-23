<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class StockMutation extends Model
{
    public const TYPE_IN = 'in';
    public const TYPE_OUT = 'out';

    public const REASON_OPNAME = 'opname';

    /** Alasan stok masuk. */
    public const IN_REASONS = [
        'pembelian' => 'Pembelian / Dari Supplier',
        'retur' => 'Retur Barang',
        'lainnya' => 'Lainnya',
    ];

    /** Alasan stok keluar. */
    public const OUT_REASONS = [
        'penjualan' => 'Penjualan / Pengiriman Pesanan',
        'rusak' => 'Barang Rusak',
        'expired' => 'Kadaluarsa',
        'retur_supplier' => 'Retur ke Supplier',
        'operasional' => 'Keperluan Operasional Internal',
    ];

    /** Tabel ini append-only: tidak ada updated_at. */
    const UPDATED_AT = null;

    protected $fillable = [
        'transaction_code',
        'product_id',
        'user_id',
        'type',
        'reason',
        'quantity',
        'stock_before',
        'stock_after',
        'supplier',
        'reference_number',
        'note',
        'transaction_date',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'stock_before' => 'integer',
            'stock_after' => 'integer',
            'transaction_date' => 'date',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Riwayat mutasi immutable. Catatan: query massal seperti
     * StockMutation::query()->delete() tidak memicu event model,
     * jadi jangan sediakan route/aksi apa pun untuk edit/hapus.
     */
    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException('Stock movement history cannot be changed.');
        });

        static::deleting(function () {
            throw new LogicException('Stock movement history cannot be deleted.');
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Label alasan yang enak dibaca (untuk tabel riwayat). */
    protected function reasonLabel(): Attribute
    {
        return Attribute::get(function () {
            $labels = self::IN_REASONS + self::OUT_REASONS + [self::REASON_OPNAME => 'Stock Opname'];

            return $labels[$this->reason] ?? ucfirst((string) $this->reason);
        });
    }

    /** +qty untuk masuk, -qty untuk keluar. */
    protected function signedQuantity(): Attribute
    {
        return Attribute::get(
            fn () => $this->type === self::TYPE_IN ? $this->quantity : -$this->quantity
        );
    }

    /**
     * Filter riwayat: from, to, type, user_id, category_id, search.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['from'] ?? null, fn ($q, $v) => $q->whereDate('transaction_date', '>=', $v))
            ->when($filters['to'] ?? null, fn ($q, $v) => $q->whereDate('transaction_date', '<=', $v))
            ->when($filters['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($filters['user_id'] ?? null, fn ($q, $v) => $q->where('user_id', $v))
            ->when($filters['category_id'] ?? null, function ($q, $v) {
                $q->whereHas('product', fn ($p) => $p->withTrashed()->where('category_id', $v));
            })
            ->when($filters['search'] ?? null, function ($q, $v) {
                $q->where(function ($w) use ($v) {
                    $w->where('transaction_code', 'like', "%{$v}%")
                        ->orWhere('reference_number', 'like', "%{$v}%")
                        ->orWhereHas('product', function ($p) use ($v) {
                            $p->withTrashed()->where(function ($x) use ($v) {
                                $x->where('name', 'like', "%{$v}%")->orWhere('sku', 'like', "%{$v}%");
                            });
                        });
                });
            });
    }
}
