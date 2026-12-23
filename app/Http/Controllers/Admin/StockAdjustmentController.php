<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ResolvesSelectedProduct;
use App\Http\Controllers\Controller;
use App\Http\Requests\StockAdjustmentRequest;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Stock opname (admin): samakan stok sistem dengan hasil hitung fisik. */
class StockAdjustmentController extends Controller
{
    use ResolvesSelectedProduct;

    public function create(Request $request): View
    {
        return view('admin.stock.adjust', [
            'selected' => $this->selectedProduct($request),
        ]);
    }

    public function store(StockAdjustmentRequest $request, StockService $stock): RedirectResponse
    {
        $mutation = $stock->adjust(
            $request->integer('product_id'),
            $request->integer('physical_stock'),
            $request->user(),
            $request->validated(),
        );

        $sign = $mutation->type === 'in' ? '+' : '-';

        return redirect()->route('stock.history')->with(
            'success',
            "Stock opname tercatat ({$mutation->transaction_code}): selisih {$sign}{$mutation->quantity}, stok sekarang {$mutation->stock_after}."
        );
    }
}
