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

    public function estaAbierto(): bool
    {
        return in_array($this->estatus, [self::ACTIVO, self::VENCIDO], true);
    }

    public function estaVencido(): bool
    {
        return $this->estaAbierto() && $this->fecha_limite->isPast();
    }

    /** Estatus real aunque el comando programado aún no haya corrido. */
    public function estatusActual(): string
    {
        return ($this->estatus === self::ACTIVO && $this->fecha_limite->isPast())
            ? self::VENCIDO
            : $this->estatus;
    }
    public function up(): void
{
    Schema::table('prestamos', fn (Blueprint $t) => $t->timestamp('aviso_enviado_at')->nullable());
}
public function down(): void
{
    Schema::table('prestamos', fn (Blueprint $t) => $t->dropColumn('aviso_enviado_at'));
}

    /** Pasa a "vencido" todo préstamo activo con hora límite pasada. Devuelve cuántos cambió. */
    public static function marcarVencidos(): int
    {
        return self::where('estatus', self::ACTIVO)
            ->where('fecha_limite', '<', now())
            ->update(['estatus' => self::VENCIDO]);
    }

    public static function generarFolio(int $id): string
    {
        return 'P-'.str_pad((string) $id, 6, '0', STR_PAD_LEFT);
    }
}