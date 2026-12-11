<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('user_id', $this->user()->id)],
            'sku' => ['nullable', 'string', 'max:40'],
            'unit' => ['required', 'string', 'max:20'],
            'buy_price' => ['required', 'integer', 'min:0'],
            'sell_price' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
        ];

        // Stok awal hanya saat produk dibuat. Setelah itu stok berubah lewat halaman Stok.
        if ($this->isMethod('post')) {
            $rules['stock'] = ['required', 'integer', 'min:0'];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama produk', 'category_id' => 'kategori', 'unit' => 'satuan',
            'buy_price' => 'harga beli', 'sell_price' => 'harga jual',
            'min_stock' => 'batas stok minimum', 'stock' => 'stok awal',
        ];
    }
}
