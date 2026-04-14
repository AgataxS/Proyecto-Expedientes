<?php

namespace App\Http\Requests\Expedientes;

use Illuminate\Foundation\Http\FormRequest;

class ChangeEstadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $comentario = $this->input('comentario');

        $estado = $this->input('estado_id');
        $estado = is_string($estado) ? trim($estado) : $estado;

        $this->merge([
            'estado_id' => ($estado === '' || $estado === null) ? null : (int) $estado,
            'comentario' => $comentario !== null ? trim((string) $comentario) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'estado_id' => ['required', 'integer', 'min:1', 'exists:expediente_estados,id'],
            'comentario' => ['nullable', 'string', 'max:500'],
        ];
    }
}
