<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laboratorio extends Model
{
    protected $table = 'laboratorios';

    protected $fillable = ['nombre', 'tipo', 'ubicacion'];

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }
}