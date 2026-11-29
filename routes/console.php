<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Marca vencidos cada 5 minutos (en la Fase 5 también enviará correos de aviso)
Schedule::command('prestamos:marcar-vencidos')->everyFiveMinutes();