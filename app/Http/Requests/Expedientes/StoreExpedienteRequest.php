<?php

namespace App\Http\Requests\Expedientes;

use Illuminate\Foundation\Http\FormRequest;

class StoreExpedienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre_comercial' => trim((string) $this->input('nombre_comercial')),
            'nombre_generico' => trim((string) $this->input('nombre_generico')),
            'concentracion' => trim((string) $this->input('concentracion')),
            'forma_farmaceutica' => trim((string) $this->input('forma_farmaceutica')),
            'cliente' => trim((string) $this->input('cliente')),
            'proveedor' => trim((string) $this->input('proveedor')),
            'solicitante' => trim((string) $this->input('solicitante')),
            'entidad' => $this->input('entidad') !== null ? trim((string) $this->input('entidad')) : null,
            'referencia' => $this->input('referencia') !== null ? trim((string) $this->input('referencia')) : null,
            'descripcion' => $this->input('descripcion') !== null ? trim((string) $this->input('descripcion')) : null,
            'fecha_ingreso' => now()->toDateString(),
        ]);
    }

    public function rules(): array
    {
        return [
            'expediente_tipo_id' => ['required', 'integer', 'exists:expediente_tipos,id'],
            'nombre_comercial' => ['required', 'string', 'max:200'],
            'nombre_generico' => ['required', 'string', 'max:200'],
            'concentracion' => ['required', 'string', 'max:100'],
            'forma_farmaceutica' => ['required', 'string', 'max:150'],
            'tipo_tramite' => ['required', 'string', 'in:inscripcion,renovacion,modificacion'],
            'cliente' => ['required', 'string', 'max:200'],
            'proveedor' => ['required', 'string', 'max:200'],
            'solicitante' => ['required', 'string', 'max:160'],
            'entidad' => ['nullable', 'string', 'max:160'],
            'fecha_ingreso' => ['required', 'date'],
            'referencia' => ['nullable', 'string', 'max:190'],
            'descripcion' => ['nullable', 'string', 'max:5000'],
            'responsable_user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
