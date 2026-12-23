<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Product;
use Illuminate\Http\Request;

trait ResolvesSelectedProduct
{
    /**
     * Produk yang sudah terpilih di form: dari old input (setelah validasi gagal)
     * atau dari query string ?product=ID (tombol cepat di daftar produk).
     */
    protected function selectedProduct(Request $request): ?Product
    {
        $id = $request->old('product_id') ?? $request->query('product');

        return $id ? Product::with('unit')->find($id) : null;
    }
}
