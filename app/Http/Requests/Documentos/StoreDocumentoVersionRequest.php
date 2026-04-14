<?php

namespace App\Http\Requests\Documentos;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentoVersionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $comentario = $this->input('comentario');
        $this->merge([
            'comentario' => $comentario !== null ? trim((string) $comentario) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'archivo' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:20480'],
            'comentario' => ['nullable', 'string', 'max:500'],
        ];
    }
}
