<?php

namespace App\Modules\Packages\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SavePackageItemsRequest extends FormRequest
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
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.service_item_id' => ['required', 'integer', Rule::exists('service_items', 'id')->withoutTrashed()],
            'rows.*.qty' => ['required', 'numeric', 'min:0'],
            'rows.*.custom_price' => ['nullable', 'numeric', 'min:0'],
            'rows.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'rows.required' => 'Daftar item wajib diisi.',
            'rows.array' => 'Daftar item tidak valid.',
            'rows.min' => 'Minimal harus ada 1 item pada paket.',
            'rows.*.service_item_id.required' => 'Service item wajib dipilih.',
            'rows.*.service_item_id.exists' => 'Service item tidak ditemukan.',
            'rows.*.qty.required' => 'Qty wajib diisi.',
            'rows.*.qty.numeric' => 'Qty harus berupa angka.',
            'rows.*.qty.min' => 'Qty minimal 0.',
            'rows.*.custom_price.numeric' => 'Harga custom harus berupa angka.',
            'rows.*.custom_price.min' => 'Harga custom minimal 0.',
        ];
    }
}
