<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $perms = $this->input('permissions', []);
        if (!is_array($perms)) $perms = [];

        $perms = array_values(array_filter(array_map(function ($v) {
            if (is_array($v)) return $v['value'] ?? $v['name'] ?? null;
            if (is_string($v)) return $v;
            return null;
        }, $perms)));

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'permissions' => $perms,
        ]);
    }

    public function rules(): array
    {
        $roleId = $this->route('role')?->id ?? null;

        return [
            'name' => ['required', 'string', 'max:60', 'unique:roles,name,' . $roleId],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ];
    }
}
