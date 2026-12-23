<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

/**
 * CRUD master produk (admin). Daftar & detail produk (read-only, untuk admin
 * dan pegawai) ada di Shared\ProductBrowseController.
 */
class ProductController extends Controller
{
    public function create(): View
    {
        return view('admin.products.form', $this->formData(new Product));
    }

    public function store(StoreProductRequest $request, StockService $stock): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image', 'initial_stock']);
        $initialStock = (int) ($request->validated('initial_stock') ?? 0);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        try {
            $product = DB::transaction(function () use ($data, $initialStock, $stock, $request) {
                $product = Product::create($data);

                if ($initialStock > 0) {
                    $stock->stockIn($product, $initialStock, $request->user(), [
                        'reason' => 'lainnya',
                        'note' => 'Stok awal produk',
                        'transaction_date' => today()->toDateString(),
                    ]);
                }

                return $product;
            });
        } catch (Throwable $e) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        return redirect()->route('products.show', $product)->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', $this->formData($product));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image']);

        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store('products', 'public');

            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $newPath;
        }

        $product->update($data);

        return redirect()->route('products.show', $product)->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->stock > 0) {
            return back()->with('error', "This product still has stock of {$product->stock}. Clear it through Stock Out or Stock Adjustment before deleting it.");
        }

        // Soft delete: riwayat mutasi tetap utuh. SKU dilepas oleh hook di model Product.
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::orderBy('name')->pluck('name', 'id'),
            'units' => Unit::orderBy('name')->get()->mapWithKeys(fn (Unit $u) => [$u->id => "{$u->name} ({$u->symbol})"]),
        ];
    }
}
