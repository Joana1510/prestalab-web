<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Solicitante extends Model
{
    use SoftDeletes;

    protected $table = 'solicitantes';

    protected $fillable = ['clave', 'nombre', 'tipo', 'grupo', 'telefono', 'email'];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }
}