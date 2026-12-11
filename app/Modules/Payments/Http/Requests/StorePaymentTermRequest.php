<?php

namespace App\Modules\Payments\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StorePaymentTermRequest extends FormRequest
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
            'label' => ['required', 'string', 'max:80'],
            'sequence' => ['required', 'integer', 'min:1', 'max:255'],
            'due_date' => ['nullable', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'label.required' => 'Label termin wajib diisi.',
            'label.max' => 'Label termin maksimal 80 karakter.',
            'sequence.required' => 'Urutan termin wajib diisi.',
            'sequence.integer' => 'Urutan termin harus berupa angka.',
            'sequence.min' => 'Urutan termin minimal 1.',
            'due_date.date' => 'Tanggal jatuh tempo tidak valid.',
            'amount.required' => 'Nominal termin wajib diisi.',
            'amount.numeric' => 'Nominal termin harus berupa angka.',
            'amount.min' => 'Nominal termin minimal 0.',
            'notes.max' => 'Catatan maksimal 255 karakter.',
        ];
    }
}
