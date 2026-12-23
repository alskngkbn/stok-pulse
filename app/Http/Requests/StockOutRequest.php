<?php

namespace App\Http\Requests;

use App\Models\StockMutation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Cek "qty <= stok saat ini" SENGAJA tidak dilakukan di sini: nilai stok bisa berubah
 * antara validasi dan penyimpanan. Pengecekan yang sah ada di StockService (di dalam
 * transaksi + lockForUpdate) dan error-nya otomatis muncul sebagai error field `quantity`.
 */
class StockOutRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->is_active;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'reason' => ['required', Rule::in(array_keys(StockMutation::OUT_REASONS))],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Pilih produk terlebih dahulu.',
            'product_id.exists' => 'Product not found or has been deleted.',
            'quantity.min' => 'Jumlah keluar harus lebih dari 0.',
            'reason.in' => 'The outgoing reason is not valid.',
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
