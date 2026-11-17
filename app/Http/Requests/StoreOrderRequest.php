<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isActive();
    }

    public function rules(): array
    {
        return [
            'nama_pelanggan' => ['nullable', 'string', 'max:100'],
            'tipe_pesanan' => ['required', Rule::in(['Dine-In', 'Takeaway'])],
            'nomor_meja' => [
                Rule::requiredIf(fn () => $this->input('tipe_pesanan') === 'Dine-In'),
                'nullable',
                'string',
                'max:20',
            ],
            'diskon_nominal' => ['nullable', 'numeric', 'min:0'],
            'metode_bayar' => ['required', Rule::in(['Tunai', 'QRIS', 'Debit/Kredit', 'Transfer'])],
            'uang_dibayar' => ['required', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::in(['Diproses', 'Selesai'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.kuantiti' => ['required', 'integer', 'min:1'],
            'items.*.catatan_khusus' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'tipe_pesanan.required' => 'Tipe pesanan (Dine-In / Takeaway) wajib dipilih.',
            'nomor_meja.required' => 'Nomor meja wajib diisi untuk pesanan Dine-In.',
            'metode_bayar.required' => 'Metode pembayaran wajib dipilih.',
            'uang_dibayar.required' => 'Nominal uang dibayar wajib diisi.',
            'items.required' => 'Keranjang pesanan tidak boleh kosong. Pilih minimal 1 menu.',
            'items.min' => 'Minimal harus ada 1 item menu dalam pesanan.',
            'items.*.product_id.exists' => 'Salah satu produk yang dipilih tidak valid.',
            'items.*.kuantiti.min' => 'Kuantiti pemesanan minimal 1 per baris.',
        ];
    }
}
