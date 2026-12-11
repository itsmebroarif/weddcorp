<?php

namespace App\Modules\Packages\Http\Requests;

use App\Core\Enums\ServiceUnit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreServiceItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('packages.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'vendor_id' => ['nullable', 'integer', Rule::exists('vendors', 'id')->withoutTrashed()],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['nullable', 'string', 'max:60', 'unique:service_items,sku'],
            'category' => ['required', 'string', 'max:80'],
            'unit' => ['required', Rule::enum(ServiceUnit::class)],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['sometimes', 'nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'vendor_id.exists' => 'Vendor tidak ditemukan.',
            'name.required' => 'Nama service item wajib diisi.',
            'name.max' => 'Nama service item maksimal 150 karakter.',
            'sku.unique' => 'SKU sudah digunakan.',
            'category.required' => 'Kategori wajib dipilih.',
            'unit.required' => 'Satuan wajib dipilih.',
            'unit.enum' => 'Satuan tidak valid.',
            'cost_price.numeric' => 'HPP harus berupa angka.',
            'cost_price.min' => 'HPP minimal 0.',
            'selling_price.numeric' => 'Harga jual harus berupa angka.',
            'selling_price.min' => 'Harga jual minimal 0.',
        ];
    }
}
