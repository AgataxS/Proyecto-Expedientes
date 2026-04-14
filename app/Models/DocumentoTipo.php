<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoTipo extends Model
{
    protected $table = 'documento_tipos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
        'extensiones',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'extensiones' => 'array',
    ];
}
