<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['Diproses', 'Selesai', 'Dibatalkan'])],
            'nomor_meja' => ['nullable', 'string', 'max:20'],
            'metode_bayar' => ['nullable', Rule::in(['Tunai', 'QRIS', 'Debit/Kredit', 'Transfer'])],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in' => 'Status pesanan harus berupa Diproses, Selesai, atau Dibatalkan.',
        ];
    }
}
