<?php

namespace App\Models;

use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * `stock` sengaja TIDAK ada di $fillable: saldo stok hanya boleh
     * berubah lewat StockService supaya selalu tercatat di stock_mutations.
     */
    protected $fillable = [
        'category_id',
        'unit_id',
        'sku',
        'name',
        'image',
        'purchase_price',
        'selling_price',
        'min_stock',
        'location',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'stock' => 'integer',
            'min_stock' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // SKU auto-generate kalau dikosongkan.
        static::creating(function (Product $product) {
            if (empty($product->sku)) {
                do {
                    $sku = 'SKU-'.strtoupper(Str::random(8));
                } while (static::withTrashed()->where('sku', $sku)->exists());

                $product->sku = $sku;
            }
        });

        // Soft delete tetap menahan unique index SKU, jadi SKU "dilepas"
        // dengan suffix agar bisa dipakai produk baru.
        static::deleting(function (Product $product) {
            if (! $product->isForceDeleting() && ! str_contains($product->sku, '~del')) {
                $product->sku = $product->sku.'~del'.$product->id;
                $product->saveQuietly();
            }
        });

        // Saat restore, kembalikan SKU asli kalau belum dipakai produk aktif lain.
        static::restoring(function (Product $product) {
            $original = preg_replace('/~del\d+$/', '', $product->sku);

            if (static::where('sku', $original)->where('id', '!=', $product->id)->exists()) {
                throw new DomainException("SKU {$original} is already used by another product, the product cannot be restored.");
            }

            $product->sku = $original;
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function stockMutations(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }

    /** URL foto produk (disk public, butuh `php artisan storage:link`), null kalau tidak ada. */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->image ? Storage::disk('public')->url($this->image) : null
        );
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function isOutOfStock(): bool
    {
        return $this->stock <= 0;
    }

    /** Stok <= stok minimum. */
    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }

    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('stock', '<=', 0);
    }

    /** Cari lewat SKU/barcode (hasil scan) atau nama barang. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, function (Builder $q, string $term) {
            $q->where(function (Builder $w) use ($term) {
                $w->where('sku', $term)
                    ->orWhere('sku', 'like', $term.'%')
                    ->orWhere('name', 'like', '%'.$term.'%');
            });
        });
    }
}
