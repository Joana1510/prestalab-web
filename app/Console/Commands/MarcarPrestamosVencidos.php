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

        return self::SUCCESS;
    }
}