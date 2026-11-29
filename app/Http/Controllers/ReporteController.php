<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('ver-reportes');

        $datos = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);

        $desde = isset($datos['desde']) ? Carbon::parse($datos['desde'])->startOfDay() : null;
        $hasta = isset($datos['hasta']) ? Carbon::parse($datos['hasta'])->endOfDay() : null;

        $rango = fn ($q, string $columna) => $q
            ->when($desde, fn ($w) => $w->where($columna, '>=', $desde))
            ->when($hasta, fn ($w) => $w->where($columna, '<=', $hasta));

        // Equipos más solicitados
        $masSolicitados = $rango(
            Prestamo::select('equipo_id', DB::raw('COUNT(*) as total'))->with('equipo.categoria'),
            'fecha_salida'
        )->groupBy('equipo_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Devoluciones tardías
        $tardias = $rango(
            Prestamo::with(['equipo', 'solicitante'])->where('estatus', Prestamo::DEVUELTO_TARDE),
            'fecha_devolucion'
        )->latest('fecha_devolucion')->get();

        return view('reportes.index', [
            'masSolicitados' => $masSolicitados,
            'tardias' => $tardias,
            'desde' => $datos['desde'] ?? '',
            'hasta' => $datos['hasta'] ?? '',
        ]);
    }
}