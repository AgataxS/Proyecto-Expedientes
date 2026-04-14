<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpedienteEstado extends Model
{
    protected $table = 'expediente_estados';

    protected $fillable = [
        'codigo',
        'nombre',
        'orden',
        'color',
        'es_final',
    ];

    protected $casts = [
        'es_final' => 'boolean',
    ];
}
