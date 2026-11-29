<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipo extends Model
{
    use SoftDeletes;

    public const DISPONIBLE = 'disponible';
    public const PRESTADO = 'prestado';
    public const MANTENIMIENTO = 'mantenimiento';
    public const BAJA = 'baja';

    protected $table = 'equipos';

    protected $fillable = [
        'codigo_inventario', 'nombre', 'categoria_id', 'marca', 'modelo',
        'num_serie', 'laboratorio_id', 'estado',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function laboratorio()
    {
        return $this->belongsTo(Laboratorio::class);
    }

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }

    public function scopeDisponibles($query)
    {
        return $query->where('estado', self::DISPONIBLE);
    }
}