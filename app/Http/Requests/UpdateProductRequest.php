<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('kode_produk')) {
            $this->merge([
                'kode_produk' => strtoupper(trim($this->input('kode_produk'))),
            ]);
        }
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id ?? $this->route('product');

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'kode_produk' => [
                'required',
                'string',
                'max:40',
                Rule::unique('products', 'kode_produk')->ignore($productId),
            ],
            'nama_produk' => ['required', 'string', 'min:3', 'max:150'],
            'harga_pokok' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0', 'gte:harga_pokok'],
            'stok' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_produk.unique' => 'Kode produk sudah digunakan oleh menu lain.',
            'harga_jual.gte' => 'Harga jual harus lebih besar atau sama dengan harga pokok.',
        ];
    }
}
