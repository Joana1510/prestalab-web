<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Bitacora extends Model
{
    protected $table = 'bitacora';

    public $timestamps = false;

    protected $fillable = ['usuario_id', 'accion', 'detalle', 'ip', 'fecha_hora'];

    protected function casts(): array
    {
        return ['fecha_hora' => 'datetime'];
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /** Atajo para registrar movimientos: Bitacora::registrar('login', 'Inicio de sesión'); */
    public static function registrar(string $accion, ?string $detalle = null, ?int $usuarioId = null): self
    {
        return self::create([
            'usuario_id' => $usuarioId ?? Auth::id(),
            'accion' => $accion,
            'detalle' => $detalle,
            'ip' => request()?->ip(),
            'fecha_hora' => now(),
        ]);
    }
}