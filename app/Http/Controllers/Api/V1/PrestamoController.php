<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PrestamoResource;
use App\Models\Bitacora;
use App\Models\Equipo;
use App\Models\Prestamo;
use App\Models\Solicitante;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PrestamoController extends Controller
{
    private const DISCO = 'local'; // privado

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Prestamo::class);
        Prestamo::marcarVencidos();

        $request->validate([
            'estatus' => ['nullable', Rule::in([
                Prestamo::ACTIVO, Prestamo::VENCIDO, Prestamo::DEVUELTO, Prestamo::DEVUELTO_TARDE,
            ])],
        ]);

        $items = Prestamo::with(['equipo', 'solicitante'])
            ->when($request->estatus, fn ($q, $v) => $q->where('estatus', $v))
            ->when($request->q, fn ($q, $v) => $q->where('folio', 'ilike', "%{$v}%"))
            ->latest('fecha_salida')
            ->paginate(15)
            ->withQueryString();

        return PrestamoResource::collection($items);
    }

    public function show(Prestamo $prestamo)
    {
        Gate::authorize('view', $prestamo);
        Prestamo::marcarVencidos();

        return new PrestamoResource($prestamo->refresh()->load(['equipo', 'solicitante']));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Prestamo::class);

        $request->merge([
            'codigo_inventario' => strtoupper(trim((string) $request->codigo_inventario)),
            'clave' => trim((string) $request->clave),
        ]);

        $datos = $request->validate([
            'codigo_inventario' => ['required', 'string', 'max:40'],
            'clave' => ['required', 'string', 'max:40'],
            'lugar_uso' => ['required', Rule::exists('laboratorios', 'nombre')],
            'fecha_limite' => ['required', 'date', 'after:now'],
            'estado_salida' => ['required', Rule::in(['bueno', 'regular'])],
            'observaciones' => ['nullable', 'string', 'max:500'],
            'foto_salida' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $equipo = Equipo::where('codigo_inventario', $datos['codigo_inventario'])->first();
        if (! $equipo) {
            throw ValidationException::withMessages(['codigo_inventario' => 'No existe un equipo activo con ese código.']);
        }

        $solicitante = Solicitante::where('clave', $datos['clave'])->first();
        if (! $solicitante) {
            throw ValidationException::withMessages(['clave' => 'No existe ese solicitante. Dalo de alta primero.']);
        }

        $ruta = $request->file('foto_salida')->store('prestamos/salida', self::DISCO);

        try {
            $prestamo = DB::transaction(function () use ($equipo, $solicitante, $datos, $ruta, $request) {
                $equipo = Equipo::whereKey($equipo->id)->lockForUpdate()->first();

                if ($equipo->estado !== Equipo::DISPONIBLE) {
                    abort(Response::HTTP_CONFLICT, "El equipo {$equipo->codigo_inventario} no está disponible (estado: {$equipo->estado}).");
                }

                $prestamo = Prestamo::create([
                    'folio' => 'TMP-'.Str::random(20),
                    'equipo_id' => $equipo->id,
                    'solicitante_id' => $solicitante->id,
                    'usuario_salida_id' => $request->user()->id,
                    'fecha_salida' => now(),
                    'fecha_limite' => $datos['fecha_limite'],
                    'foto_salida' => $ruta,
                    'lugar_uso' => $datos['lugar_uso'],
                    'estado_salida' => $datos['estado_salida'],
                    'observaciones' => $datos['observaciones'] ?? null,
                    'estatus' => Prestamo::ACTIVO,
                ]);

                $prestamo->update(['folio' => Prestamo::generarFolio($prestamo->id)]);
                $equipo->update(['estado' => Equipo::PRESTADO]);

                Bitacora::registrar('api_prestamo_registrado',
                    "Folio {$prestamo->folio}: {$equipo->codigo_inventario} a {$solicitante->clave}", $request->user()->id);

                return $prestamo;
            });
        } catch (\Throwable $e) {
            Storage::disk(self::DISCO)->delete($ruta);
            throw $e;
        }

        return (new PrestamoResource($prestamo->load(['equipo', 'solicitante'])))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function devolver(Request $request, Prestamo $prestamo)
    {
        Gate::authorize('devolver', $prestamo);

        $datos = $request->validate([
            'estado_devolucion' => ['required', Rule::in(['bueno', 'dano'])],
            'observaciones' => ['nullable', 'required_if:estado_devolucion,dano', 'string', 'max:500'],
            'foto_devolucion' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if (! $prestamo->estaAbierto()) {
            return response()->json(['message' => 'Este préstamo ya fue devuelto.'], Response::HTTP_CONFLICT);
        }

        $ruta = $request->file('foto_devolucion')->store('prestamos/devolucion', self::DISCO);

        try {
            DB::transaction(function () use ($prestamo, $datos, $ruta, $request) {
                $p = Prestamo::whereKey($prestamo->id)->lockForUpdate()->first();

                if (! $p->estaAbierto()) {
                    abort(Response::HTTP_CONFLICT, 'Este préstamo ya fue devuelto.');
                }

                $ahora = now();
                $obs = $p->observaciones;
                if (! empty($datos['observaciones'])) {
                    $obs = trim(($obs ? $obs."\n" : '').'[Devolución] '.$datos['observaciones']);
                }

                $p->update([
                    'usuario_devolucion_id' => $request->user()->id,
                    'fecha_devolucion' => $ahora,
                    'foto_devolucion' => $ruta,
                    'estado_devolucion' => $datos['estado_devolucion'],
                    'observaciones' => $obs,
                    'estatus' => $ahora->greaterThan($p->fecha_limite) ? Prestamo::DEVUELTO_TARDE : Prestamo::DEVUELTO,
                ]);

                Equipo::withTrashed()->whereKey($p->equipo_id)->update([
                    'estado' => $datos['estado_devolucion'] === 'dano' ? Equipo::MANTENIMIENTO : Equipo::DISPONIBLE,
                ]);

                Bitacora::registrar('api_devolucion_registrada',
                    "Folio {$p->folio}: {$p->estatus}, estado {$datos['estado_devolucion']}", $request->user()->id);
            });
        } catch (\Throwable $e) {
            Storage::disk(self::DISCO)->delete($ruta);
            throw $e;
        }

        return new PrestamoResource($prestamo->refresh()->load(['equipo', 'solicitante']));
    }

    public function foto(Prestamo $prestamo, string $tipo)
    {
        Gate::authorize('view', $prestamo);

        $ruta = $tipo === 'salida' ? $prestamo->foto_salida : $prestamo->foto_devolucion;
        abort_unless($ruta && Storage::disk(self::DISCO)->exists($ruta), 404);

        return Storage::disk(self::DISCO)->response($ruta, null, [
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}