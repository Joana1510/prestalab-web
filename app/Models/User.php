<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROL_ADMIN = 'administrador';
    public const ROL_LABORATORISTA = 'laboratorista';
    public const ROL_CONSULTA = 'consulta';

    protected $fillable = [
        'name', 'email', 'password', 'rol', 'activo', 'google_id',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function esAdmin(): bool
    {
        return $this->rol === self::ROL_ADMIN;
    }

    public function esLaboratorista(): bool
    {
        return $this->rol === self::ROL_LABORATORISTA;
    }

    public function esConsulta(): bool
    {
        return $this->rol === self::ROL_CONSULTA;
    }

    public function prestamosSalida()
    {
        return $this->hasMany(Prestamo::class, 'usuario_salida_id');
    }
}