<?php

namespace App\Modules\Payments\Http\Requests;

use App\Core\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('payments.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'client_id' => ['required', 'integer', Rule::exists('clients', 'id')->withoutTrashed()],
            'payment_term_id' => ['nullable', 'integer', Rule::exists('payment_terms', 'id')],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['nullable', Rule::enum(PaymentMethod::class)],
            'bank_account' => ['nullable', 'string', 'max:80'],
            'paid_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'client_id.required' => 'Klien wajib dipilih.',
            'client_id.exists' => 'Klien tidak ditemukan.',
            'payment_term_id.exists' => 'Termin pembayaran tidak ditemukan.',
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.numeric' => 'Nominal pembayaran harus berupa angka.',
            'amount.min' => 'Nominal pembayaran harus lebih besar dari nol.',
            'method.enum' => 'Metode pembayaran tidak valid.',
            'paid_at.date' => 'Tanggal pembayaran tidak valid.',
        ];
    }
}
