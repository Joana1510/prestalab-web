<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    public const ACTIVO = 'activo';
    public const VENCIDO = 'vencido';
    public const DEVUELTO = 'devuelto';
    public const DEVUELTO_TARDE = 'devuelto_tarde';

    protected $table = 'prestamos';

    protected $fillable = [
        'folio', 'equipo_id', 'solicitante_id', 'usuario_salida_id',
        'usuario_devolucion_id', 'fecha_salida', 'fecha_limite', 'fecha_devolucion',
        'foto_salida', 'foto_devolucion', 'lugar_uso', 'estado_salida',
        'estado_devolucion', 'observaciones', 'estatus',
    ];

    protected function casts(): array
    {
        return [
            'fecha_salida' => 'datetime',
            'fecha_limite' => 'datetime',
            'fecha_devolucion' => 'datetime',
        ];
    }

    public function equipo()
    {
        return $this->belongsTo(Equipo::class)->withTrashed();
    }

    public function solicitante()
    {
        return $this->belongsTo(Solicitante::class)->withTrashed();
    }

    public function usuarioSalida()
    {
        return $this->belongsTo(User::class, 'usuario_salida_id');
    }

    public function usuarioDevolucion()
    {
        return $this->belongsTo(User::class, 'usuario_devolucion_id');
    }

    /** Préstamos sin devolver cuya hora límite ya pasó (cálculo al consultar). */
    public function scopeVencidos($query)
    {
        return $query->whereIn('estatus', [self::ACTIVO, self::VENCIDO])
                     ->where('fecha_limite', '<', now());
    }

    public function scopeAbiertos($query)
    {
        return $query->whereIn('estatus', [self::ACTIVO, self::VENCIDO]);
    }

    public function estaVencido(): bool
    {
        return in_array($this->estatus, [self::ACTIVO, self::VENCIDO])
            && $this->fecha_limite->isPast();
    }
}