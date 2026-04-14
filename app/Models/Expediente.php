<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expediente extends Model
{
    protected $fillable = [
        'numero',
        'codigo',
        'expediente_tipo_id',
        'estado_id',
        'nombre_comercial',
        'nombre_generico',
        'concentracion',
        'forma_farmaceutica',
        'tipo_tramite',
        'cliente',
        'proveedor',
        'solicitante',
        'entidad',
        'fecha_ingreso',
        'referencia',
        'descripcion',
        'responsable_user_id',
        'asignado_desde',
        'created_by',
        'updated_by',
        'validacion_estado',
        'validado_en',
        'validado_por',
        'bloqueado',
        'bloqueado_en',
        'bloqueado_por',
        'ultima_actividad_at',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date:Y-m-d',
        'validado_en' => 'datetime',
        'bloqueado_en' => 'datetime',
        'bloqueado' => 'boolean',
        'asignado_desde' => 'datetime',
        'ultima_actividad_at' => 'datetime',
    ];

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(ExpedienteTipo::class, 'expediente_tipo_id');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(ExpedienteEstado::class, 'estado_id');
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_user_id');
    }

    public function historialEstados(): HasMany
    {
        return $this->hasMany(ExpedienteHistorialEstado::class, 'expediente_id')->orderByDesc('id');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(ExpedienteDocumento::class, 'expediente_id')->orderByDesc('id');
    }

    public function armados(): HasMany
    {
        return $this->hasMany(\App\Models\Armado::class, 'expediente_id')->latest('id');
    }

    public function ultimoArmado()
    {
        return $this->hasOne(\App\Models\Armado::class, 'expediente_id')->latestOfMany();
    }

    public function validaciones(): HasMany
    {
        return $this->hasMany(\App\Models\Validacion::class, 'expediente_id')->latest('id');
    }

    public function ultimaValidacion()
    {
        return $this->hasOne(\App\Models\Validacion::class, 'expediente_id')->latestOfMany();
    }

    public function validadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validado_por');
    }

    public function bloqueadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bloqueado_por');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(ExpedienteAsignacion::class, 'expediente_id')->latest('id');
    }

    public function analistas(): HasMany
    {
        return $this->hasMany(ExpedienteAnalista::class, 'expediente_id')->latest('id');
    }

    public function asignacionActiva()
    {
        return $this->hasOne(ExpedienteAsignacion::class, 'expediente_id')
            ->where('activo', true)
            ->latestOfMany();
    }

    public function makeCodigo(): string
    {
        $n = (int) ($this->numero ?: $this->id ?: 0);
        return 'EXP-'.str_pad((string) $n, 6, '0', STR_PAD_LEFT);
    }
}
