<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $roles = $this->input('roles', []);
        if (!is_array($roles)) $roles = [];

        $roles = array_values(array_filter(array_map(function ($v) {
            if (is_array($v)) return $v['value'] ?? $v['name'] ?? null;
            if (is_string($v)) return $v;
            return null;
        }, $roles)));

        $password = $this->input('password');
        $password = is_string($password) ? trim($password) : $password;

        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'name' => trim((string) $this->input('name')),
            'roles' => $roles,
            // clave: nullable acepta null, no ''.
            'password' => ($password === '' ? null : $password),
        ]);
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? null;

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email,' . $userId],
            'telefono' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', Password::min(8)->letters()->numbers()],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ];
    }
}
