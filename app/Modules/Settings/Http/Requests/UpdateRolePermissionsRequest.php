<?php

namespace App\Modules\Settings\Http\Requests;

use App\Core\Enums\UserRole;
use App\Core\Support\Permissions;
use App\Modules\Auth\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateRolePermissionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Role|null $role */
        $role = $this->route('role');

        return Gate::allows('accounts.manage')
            && $role?->name !== UserRole::SuperAdmin->value;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = ['permissions' => ['required', 'array']];

        foreach (Permissions::columns() as $column) {
            $rules['permissions.'.$column] = ['required', 'boolean'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['permissions.required' => 'Data hak akses tidak ditemukan.'];
    }
}
