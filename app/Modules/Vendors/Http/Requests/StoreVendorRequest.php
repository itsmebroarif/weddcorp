<?php

namespace App\Modules\Vendors\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreVendorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('vendors.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'vendor_category_id' => [
                'nullable',
                Rule::when($this->input('vendor_category_id') !== '__new__', ['integer', Rule::exists('vendor_categories', 'id')]),
            ],
            'new_category_name' => ['required_if:vendor_category_id,__new__', 'nullable', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:120'],
            'contact_person' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:160'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:80'],
            'bank_name' => ['nullable', 'string', 'max:80'],
            'bank_account' => ['nullable', 'string', 'max:40'],
            'bank_holder' => ['nullable', 'string', 'max:120'],
            'website' => ['nullable', 'string', 'max:255'],
            'rating' => ['nullable', 'integer', 'min:0', 'max:5'],
            'notes' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['sometimes', 'nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'vendor_category_id.exists' => 'Kategori vendor tidak ditemukan.',
            'new_category_name.required_if' => 'Nama kategori baru wajib diisi bila memilih opsi Yang Lainnya.',
            'name.required' => 'Nama vendor wajib diisi.',
            'name.max' => 'Nama vendor maksimal 120 karakter.',
            'email.email' => 'Format email tidak valid.',
            'rating.integer' => 'Rating harus berupa angka.',
            'rating.min' => 'Rating minimal 0.',
            'rating.max' => 'Rating maksimal 5.',
        ];
    }
}
