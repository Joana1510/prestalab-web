<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Prestamo;

class DashboardController extends Controller
{
    public function index()
    {
        // Cálculo al consultar: pasa a "vencido" todo préstamo activo con hora límite pasada
        Prestamo::marcarVencidos();

        $contadores = [
            'disponibles'   => Equipo::where('estado', Equipo::DISPONIBLE)->count(),
            'prestados'     => Equipo::where('estado', Equipo::PRESTADO)->count(),
            'mantenimiento' => Equipo::where('estado', Equipo::MANTENIMIENTO)->count(),
            'vencidos'      => Prestamo::where('estatus', Prestamo::VENCIDO)->count(),
        ];

        $vencidos = Prestamo::with(['equipo', 'solicitante'])
            ->where('estatus', Prestamo::VENCIDO)
            ->orderBy('fecha_limite')
            ->get();

        $recientes = Prestamo::with(['equipo', 'solicitante'])
            ->latest('fecha_salida')
            ->limit(5)
            ->get();

        return view('dashboard', compact('contadores', 'vencidos', 'recientes'));
    }
}