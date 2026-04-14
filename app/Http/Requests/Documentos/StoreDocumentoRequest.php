<?php

namespace App\Http\Requests\Documentos;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentoRequest extends FormRequest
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
            'documento_tipo_id' => ['required', 'integer', 'exists:documento_tipos,id'],
            'archivo' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:20480'],
            'comentario' => ['nullable', 'string', 'max:500'],
            'requerido' => ['nullable', 'boolean'],
        ];
    }
}
