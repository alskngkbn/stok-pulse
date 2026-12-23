<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Daftar & detail produk, read-only, untuk admin dan pegawai. */
class ProductBrowseController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer'],
            'stock' => ['nullable', 'in:low,out'],
        ]);

        $products = Product::query()
            ->with(['category', 'unit'])
            ->search($request->query('q'))
            ->when($request->query('category'), fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->query('stock') === 'low', fn ($q) => $q->lowStock())
            ->when($request->query('stock') === 'out', fn ($q) => $q->outOfStock())
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'unit']);

        $mutations = $product->stockMutations()
            ->with('user')
            ->latest('id')
            ->paginate(15);

        return view('products.show', compact('product', 'mutations'));
    }

    /** Endpoint untuk pencarian produk di form stok (ketik nama atau scan barcode SKU). */
    public function search(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));

        if ($term === '') {
            return response()->json([]);
        }

        $results = Product::query()
            ->with('unit')
            ->search($term)
            ->orderBy('name')
            ->limit(10)
            ->get()
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'sku' => $p->sku,
                'name' => $p->name,
                'stock' => $p->stock,
                'unit' => $p->unit->symbol,
            ]);

        return response()->json($results);
    }
}
