<?php

namespace App\Modules\Payments\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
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
            'client_id' => ['nullable', 'integer', Rule::exists('clients', 'id')->withoutTrashed()],
            'vendor_id' => ['nullable', 'integer', Rule::exists('vendors', 'id')->withoutTrashed()],
            'category' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'incurred_at' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'client_id.exists' => 'Klien tidak ditemukan.',
            'vendor_id.exists' => 'Vendor tidak ditemukan.',
            'category.required' => 'Kategori biaya wajib diisi.',
            'category.max' => 'Kategori biaya maksimal 80 karakter.',
            'description.required' => 'Deskripsi biaya wajib diisi.',
            'description.max' => 'Deskripsi biaya maksimal 255 karakter.',
            'amount.required' => 'Nominal biaya wajib diisi.',
            'amount.numeric' => 'Nominal biaya harus berupa angka.',
            'amount.min' => 'Nominal biaya minimal 0.',
            'incurred_at.required' => 'Tanggal biaya wajib diisi.',
            'incurred_at.date' => 'Tanggal biaya tidak valid.',
        ];
    }
}
