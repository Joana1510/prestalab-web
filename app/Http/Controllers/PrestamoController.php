<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Equipo;
use App\Models\Laboratorio;
use App\Models\Prestamo;
use App\Models\Solicitante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PrestamoController extends Controller
{
    private const DISCO = 'local'; // privado: las fotos NO son públicas

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Prestamo::class);

        Prestamo::marcarVencidos();

        $tab = in_array($request->tab, ['activos', 'vencidos', 'historial'], true) ? $request->tab : 'activos';

        $consulta = Prestamo::with(['equipo', 'solicitante'])
            ->when($request->q, function ($q, $v) {
                $like = "%{$v}%";
                $q->where(fn ($w) => $w
                    ->where('folio', 'ilike', $like)
                    ->orWhereIn('equipo_id', Equipo::withTrashed()->select('id')
                        ->where(fn ($e) => $e->where('codigo_inventario', 'ilike', $like)->orWhere('nombre', 'ilike', $like)))
                    ->orWhereIn('solicitante_id', Solicitante::withTrashed()->select('id')
                        ->where(fn ($s) => $s->where('clave', 'ilike', $like)->orWhere('nombre', 'ilike', $like))));
            });

        $consulta = match ($tab) {
            'activos' => $consulta->where('estatus', Prestamo::ACTIVO)->orderBy('fecha_limite'),
            'vencidos' => $consulta->where('estatus', Prestamo::VENCIDO)->orderBy('fecha_limite'),
            'historial' => $consulta->whereIn('estatus', [Prestamo::DEVUELTO, Prestamo::DEVUELTO_TARDE])->latest('fecha_salida'),
        };

        return view('prestamos.index', [
            'prestamos' => $consulta->paginate(10)->withQueryString(),
            'tab' => $tab,
            'conteos' => [
                'activos' => Prestamo::where('estatus', Prestamo::ACTIVO)->count(),
                'vencidos' => Prestamo::where('estatus', Prestamo::VENCIDO)->count(),
                'historial' => Prestamo::whereIn('estatus', [Prestamo::DEVUELTO, Prestamo::DEVUELTO_TARDE])->count(),
            ],
        ]);
    }

    public function create(Request $request)
    {
        Gate::authorize('create', Prestamo::class);

        return view('prestamos.create', [
            'equipos' => Equipo::disponibles()->orderBy('codigo_inventario')->get(['id', 'codigo_inventario', 'nombre']),
            'solicitantes' => Solicitante::orderBy('nombre')->get(['id', 'clave', 'nombre', 'tipo', 'grupo']),
            'lugares' => Laboratorio::orderBy('nombre')->pluck('nombre'),
            'codigo' => $request->query('equipo'),
        ]);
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
        ], [
            'codigo_inventario.required' => 'Indica el código de inventario del equipo.',
            'clave.required' => 'Indica la matrícula o número de empleado.',
            'lugar_uso.required' => 'Selecciona el lugar de uso.',
            'lugar_uso.exists' => 'El lugar de uso no está en el catálogo.',
            'fecha_limite.required' => 'Indica la hora límite de devolución.',
            'fecha_limite.after' => 'La hora límite debe ser posterior a la hora actual.',
            'foto_salida.required' => 'La foto de salida es obligatoria.',
            'foto_salida.image' => 'El archivo debe ser una imagen JPG o PNG.',
            'foto_salida.mimes' => 'La foto debe ser JPG o PNG.',
            'foto_salida.max' => 'La foto no debe pesar más de 2 MB.',
            'foto_salida.uploaded' => 'No se pudo subir la foto. Verifica que pese menos de 2 MB.',
        ]);

        $equipo = Equipo::where('codigo_inventario', $datos['codigo_inventario'])->first();
        if (! $equipo) {
            throw ValidationException::withMessages(['codigo_inventario' => 'No existe un equipo activo con ese código de inventario.']);
        }

        $solicitante = Solicitante::where('clave', $datos['clave'])->first();
        if (! $solicitante) {
            throw ValidationException::withMessages(['clave' => 'No existe ese solicitante. Dalo de alta primero.']);
        }

        // Nombre único generado por Laravel (hash); la BD solo guarda la ruta
        $ruta = $request->file('foto_salida')->store('prestamos/salida', self::DISCO);

        try {
            $prestamo = DB::transaction(function () use ($equipo, $solicitante, $datos, $ruta) {
                // Bloqueo de fila: evita que dos personas presten el mismo equipo a la vez
                $equipo = Equipo::whereKey($equipo->id)->lockForUpdate()->first();

                if ($equipo->estado !== Equipo::DISPONIBLE) {
                    throw ValidationException::withMessages([
                        'codigo_inventario' => "El equipo {$equipo->codigo_inventario} no está disponible (estado: {$equipo->estado}).",
                    ]);
                }

                $prestamo = Prestamo::create([
                    'folio' => 'TMP-'.Str::random(20),
                    'equipo_id' => $equipo->id,
                    'solicitante_id' => $solicitante->id,
                    'usuario_salida_id' => auth()->id(),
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

                Bitacora::registrar('prestamo_registrado',
                    "Folio {$prestamo->folio}: {$equipo->codigo_inventario} a {$solicitante->clave} ({$datos['lugar_uso']})");

                return $prestamo;
            });
        } catch (\Throwable $e) {
            Storage::disk(self::DISCO)->delete($ruta); // no dejar fotos huérfanas
            throw $e;
        }

        return redirect()->route('prestamos.show', $prestamo)
            ->with('ok', "Préstamo {$prestamo->folio} registrado. El equipo quedó como prestado.");
    }

    public function show(Prestamo $prestamo)
    {
        Gate::authorize('view', $prestamo);

        $prestamo->load(['equipo.categoria', 'solicitante', 'usuarioSalida', 'usuarioDevolucion']);

        return view('prestamos.show', compact('prestamo'));
    }

    public function devolver(Prestamo $prestamo)
    {
        Gate::authorize('devolver', $prestamo);

        if (! $prestamo->estaAbierto()) {
            return redirect()->route('prestamos.show', $prestamo)->with('error', 'Este préstamo ya fue devuelto.');
        }

        $prestamo->load(['equipo', 'solicitante']);

        return view('prestamos.devolver', compact('prestamo'));
    }

    public function registrarDevolucion(Request $request, Prestamo $prestamo)
    {
        Gate::authorize('devolver', $prestamo);

        $datos = $request->validate([
            'estado_devolucion' => ['required', Rule::in(['bueno', 'dano'])],
            'observaciones' => ['nullable', 'required_if:estado_devolucion,dano', 'string', 'max:500'],
            'foto_devolucion' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'estado_devolucion.required' => 'Indica en qué estado regresó el equipo.',
            'observaciones.required_if' => 'Describe el daño en las observaciones.',
            'foto_devolucion.required' => 'La foto de llegada es obligatoria.',
            'foto_devolucion.image' => 'El archivo debe ser una imagen JPG o PNG.',
            'foto_devolucion.mimes' => 'La foto debe ser JPG o PNG.',
            'foto_devolucion.max' => 'La foto no debe pesar más de 2 MB.',
            'foto_devolucion.uploaded' => 'No se pudo subir la foto. Verifica que pese menos de 2 MB.',
        ]);

        $ruta = $request->file('foto_devolucion')->store('prestamos/devolucion', self::DISCO);

        try {
            DB::transaction(function () use ($prestamo, $datos, $ruta) {
                $p = Prestamo::whereKey($prestamo->id)->lockForUpdate()->first();

                if (! $p->estaAbierto()) {
                    throw ValidationException::withMessages(['foto_devolucion' => 'Este préstamo ya fue devuelto.']);
                }

                $ahora = now();
                $tarde = $ahora->greaterThan($p->fecha_limite);

                $obs = $p->observaciones;
                if (! empty($datos['observaciones'])) {
                    $obs = trim(($obs ? $obs."\n" : '').'[Devolución] '.$datos['observaciones']);
                }

                $p->update([
                    'usuario_devolucion_id' => auth()->id(),
                    'fecha_devolucion' => $ahora,
                    'foto_devolucion' => $ruta,
                    'estado_devolucion' => $datos['estado_devolucion'],
                    'observaciones' => $obs,
                    'estatus' => $tarde ? Prestamo::DEVUELTO_TARDE : Prestamo::DEVUELTO,
                ]);

                // Con daño pasa a mantenimiento; si no, vuelve a disponible
                Equipo::withTrashed()->whereKey($p->equipo_id)->update([
                    'estado' => $datos['estado_devolucion'] === 'dano' ? Equipo::MANTENIMIENTO : Equipo::DISPONIBLE,
                ]);

                Bitacora::registrar('devolucion_registrada',
                    "Folio {$p->folio}: {$p->estatus}, estado {$datos['estado_devolucion']}");
            });
        } catch (\Throwable $e) {
            Storage::disk(self::DISCO)->delete($ruta);
            throw $e;
        }

        $prestamo->refresh();
        $mensaje = $prestamo->estatus === Prestamo::DEVUELTO_TARDE
            ? "Devolución registrada como TARDÍA ({$prestamo->folio})."
            : "Devolución registrada ({$prestamo->folio}).";
        if ($prestamo->estado_devolucion === 'dano') {
            $mensaje .= ' El equipo pasó a mantenimiento.';
        }

        return redirect()->route('prestamos.show', $prestamo)->with('ok', $mensaje);
    }

    public function comprobante(Prestamo $prestamo)
    {
        Gate::authorize('create', Prestamo::class);

        $prestamo->load(['equipo.categoria', 'solicitante', 'usuarioSalida']);

        return view('prestamos.comprobante', compact('prestamo'));
    }

    /** Sirve la foto solo a usuarios autenticados con permiso (disco privado). */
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