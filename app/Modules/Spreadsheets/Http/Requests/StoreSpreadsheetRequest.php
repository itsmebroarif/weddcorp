<?php

namespace App\Modules\Spreadsheets\Http\Requests;

use App\Core\Enums\SpreadsheetType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreSpreadsheetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('spreadsheets.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(SpreadsheetType::class)],
            'name' => ['required', 'string', 'max:150'],
            'client_id' => ['nullable', 'integer', Rule::exists('clients', 'id')->withoutTrashed()],
            'grid_data' => ['nullable', 'array'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Jenis spreadsheet wajib dipilih.',
            'type.enum' => 'Jenis spreadsheet tidak valid.',
            'name.required' => 'Nama spreadsheet wajib diisi.',
            'name.max' => 'Nama spreadsheet maksimal 150 karakter.',
            'client_id.exists' => 'Klien tidak ditemukan.',
            'grid_data.array' => 'Data grid tidak valid.',
        ];
    }
}
