<?php

namespace App\Modules\Packages\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateClientPackageItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('clients.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'nullable', 'string', 'max:150'],
            'qty' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'custom_price' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'selling_price' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'discount' => ['sometimes', 'nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.max' => 'Nama item maksimal 150 karakter.',
            'qty.numeric' => 'Qty harus berupa angka.',
            'qty.min' => 'Qty minimal 0.',
            'custom_price.numeric' => 'Harga custom harus berupa angka.',
            'custom_price.min' => 'Harga custom minimal 0.',
            'selling_price.numeric' => 'Harga jual harus berupa angka.',
            'selling_price.min' => 'Harga jual minimal 0.',
            'discount.numeric' => 'Diskon harus berupa angka.',
            'discount.min' => 'Diskon minimal 0.',
        ];
    }
}
