<?php

namespace App\Modules\Spreadsheets\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class SaveSpreadsheetDataRequest extends FormRequest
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
            'grid' => ['required', 'array'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'grid.required' => 'Data grid wajib dikirim.',
            'grid.array' => 'Data grid tidak valid.',
            'version.required' => 'Versi data wajib dikirim.',
            'version.integer' => 'Versi data tidak valid.',
            'version.min' => 'Versi data tidak valid.',
        ];
    }
}
