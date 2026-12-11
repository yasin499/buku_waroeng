<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', Rule::exists('products', 'id')->where('user_id', $this->user()->id)],
            'type' => ['required', Rule::in(['in', 'out', 'adjustment'])],
            // Penyesuaian = stok sebenarnya hasil hitung, boleh 0.
            'quantity' => ['required', 'integer', $this->input('type') === 'adjustment' ? 'min:0' : 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['product_id' => 'produk', 'type' => 'jenis', 'quantity' => 'jumlah', 'note' => 'catatan'];
    }
}
