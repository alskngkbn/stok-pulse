<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Concerns\ResolvesSelectedProduct;
use App\Http\Controllers\Controller;
use App\Http\Requests\StockInRequest;
use App\Models\StockMutation;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockInController extends Controller
{
    use ResolvesSelectedProduct;

    public function create(Request $request): View
    {
        return view('stock.in', [
            'selected' => $this->selectedProduct($request),
            'reasons' => StockMutation::IN_REASONS,
        ]);
    }

    public function store(StockInRequest $request, StockService $stock): RedirectResponse
    {
        $mutation = $stock->stockIn(
            $request->integer('product_id'),
            $request->integer('quantity'),
            $request->user(),
            $request->validated(),
        );

        return redirect()->route('stock.history')->with(
            'success',
            "Stok masuk tercatat ({$mutation->transaction_code}): {$mutation->product->name} +{$mutation->quantity}, stok sekarang {$mutation->stock_after}."
        );
    }
}
