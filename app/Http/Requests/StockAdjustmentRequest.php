<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Stock opname: set stok sistem = stok fisik hasil hitung. Admin only. */
class StockAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'physical_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            // Wajib: penyesuaian stok tanpa alasan merusak audit trail.
            'note' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Pilih produk terlebih dahulu.',
            'product_id.exists' => 'Product not found or has been deleted.',
            'physical_stock.required' => 'Isi jumlah stok fisik hasil hitung.',
            'note.required' => 'Adjustment reason / note is required.',
            'transaction_date.before_or_equal' => 'Transaction date cannot be in the future.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'transaction_date' => $this->input('transaction_date') ?: now()->toDateString(),
        ]);
    }
}
