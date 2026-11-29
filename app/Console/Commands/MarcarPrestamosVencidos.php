<?php

namespace App\Console\Commands;

use App\Models\Bitacora;
use App\Models\Prestamo;
use Illuminate\Console\Command;

class MarcarPrestamosVencidos extends Command
{
    protected $signature = 'prestamos:marcar-vencidos';

    protected $description = 'Marca como vencidos los préstamos activos cuya hora límite ya pasó';

    public function handle(): int
{
    $n = Prestamo::marcarVencidos();
    $this->info("Préstamos marcados como vencidos: {$n}");
    if ($n > 0) {
        Bitacora::registrar('prestamos_vencidos', "{$n} préstamo(s) marcados como vencidos por el sistema");
    }

    $enviados = 0;
    Prestamo::with(['solicitante', 'equipo'])
        ->where('estatus', Prestamo::VENCIDO)
        ->whereNull('aviso_enviado_at')
        ->each(function (Prestamo $p) use (&$enviados) {
            if (! $p->solicitante?->email) {
                return;
            }
            \Illuminate\Support\Facades\Mail::to($p->solicitante->email)
                ->send(new \App\Mail\PrestamoVencidoMail($p));
            $p->update(['aviso_enviado_at' => now()]);
            $enviados++;
        });

    $this->info("Avisos enviados: {$enviados}");
    return self::SUCCESS;
}
}