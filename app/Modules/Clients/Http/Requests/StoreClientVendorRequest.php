<?php

namespace App\Modules\Clients\Http\Requests;

use App\Core\Enums\VendorAssignmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreClientVendorRequest extends FormRequest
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
            'vendor_id' => ['required', 'integer', Rule::exists('vendors', 'id')->withoutTrashed()],
            'service_item_id' => ['nullable', 'integer', Rule::exists('service_items', 'id')->withoutTrashed()],
            'title' => ['nullable', 'string', 'max:180'],
            'agreed_price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::enum(VendorAssignmentStatus::class)],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'vendor_id.required' => 'Vendor wajib dipilih.',
            'vendor_id.exists' => 'Vendor tidak ditemukan.',
            'service_item_id.exists' => 'Service item tidak ditemukan.',
            'title.max' => 'Judul pekerjaan maksimal 180 karakter.',
            'agreed_price.numeric' => 'Harga sepakat harus berupa angka.',
            'agreed_price.min' => 'Harga sepakat minimal 0.',
            'status.enum' => 'Status penugasan tidak valid.',
            'due_date.date' => 'Tanggal jatuh tempo tidak valid.',
        ];
    }
}
