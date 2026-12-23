<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'unit_id' => ['required', 'integer', 'exists:units,id'],

            // Kosong = auto-generate. Produk soft-deleted tidak memblokir SKU.
            'sku' => [
                'nullable',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9._\-\/]+$/',
                Rule::unique('products', 'sku')->whereNull('deleted_at'),
            ],
            'name' => ['required', 'string', 'max:150'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'purchase_price' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],

            'min_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'location' => ['nullable', 'string', 'max:50'],

            // `stock` tidak ditulis langsung ke products. Kalau diisi, controller mencatatnya
            // sebagai transaksi Stok Masuk ("Stok awal produk") lewat StockService.
            'initial_stock' => ['nullable', 'integer', 'min:0', 'max:1000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'sku.unique' => 'This SKU is already used by another product.',
            'sku.regex' => 'SKU hanya boleh huruf, angka, titik, strip, underscore, dan garis miring.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sku' => $this->filled('sku') ? trim((string) $this->input('sku')) : null,
        ]);
    }
}
