<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Concerns\ResolvesSelectedProduct;
use App\Http\Controllers\Controller;
use App\Http\Requests\StockOutRequest;
use App\Models\StockMutation;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOutController extends Controller
{
    use ResolvesSelectedProduct;

    public function create(Request $request): View
    {
        return view('stock.out', [
            'selected' => $this->selectedProduct($request),
            'reasons' => StockMutation::OUT_REASONS,
        ]);
    }

    /**
     * Kalau stok kurang, StockService melempar ValidationException (field `quantity`)
     * sehingga user otomatis dikembalikan ke form dengan pesan error.
     */
    public function store(StockOutRequest $request, StockService $stock): RedirectResponse
    {
        $mutation = $stock->stockOut(
            $request->integer('product_id'),
            $request->integer('quantity'),
            $request->user(),
            $request->validated(),
        );

        $product = $mutation->product;

        $redirect = redirect()->route('stock.history')->with(
            'success',
            "Stok keluar tercatat ({$mutation->transaction_code}): {$product->name} -{$mutation->quantity}, stok sekarang {$mutation->stock_after}."
        );

        if ($product->isLowStock()) {
            $redirect->with('warning', "Stok {$product->name} tinggal {$product->stock} (batas minimum {$product->min_stock}). Segera restock.");
        }

        return $redirect;
    }
}
