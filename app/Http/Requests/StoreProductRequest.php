<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'kode_produk' => ['required', 'string', 'max:40', 'unique:products,kode_produk'],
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
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'kode_produk.required' => 'Kode produk (SKU) wajib diisi.',
            'kode_produk.unique' => 'Kode produk tersebut sudah terdaftar.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga_pokok.required' => 'Harga pokok (HPP) wajib diisi.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.gte' => 'Harga jual tidak boleh lebih rendah dari harga pokok (modal).',
            'stok.required' => 'Stok awal wajib diisi.',
            'stok.min' => 'Stok tidak boleh bernilai negatif.',
            'unit.required' => 'Satuan unit (Cup/Porsi/Pcs) wajib diisi.',
        ];
    }
}
