<?php

namespace App\Modules\Payments\Http\Requests;

use App\Core\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdatePaymentRequest extends FormRequest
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
            'payment_term_id' => ['nullable', 'integer', Rule::exists('payment_terms', 'id')],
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
            'payment_term_id.exists' => 'Termin pembayaran tidak ditemukan.',
            'method.enum' => 'Metode pembayaran tidak valid.',
            'paid_at.date' => 'Tanggal pembayaran tidak valid.',
        ];
    }
}
