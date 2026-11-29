<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Categoria;
use App\Models\Equipo;
use App\Models\Laboratorio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Equipo::class);

        $equipos = Equipo::with(['categoria', 'laboratorio'])
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('codigo_inventario', 'ilike', "%{$v}%")
                ->orWhere('nombre', 'ilike', "%{$v}%")
                ->orWhere('num_serie', 'ilike', "%{$v}%")))
            ->when($request->estado, fn ($q, $v) => $q->where('estado', $v))
            ->when($request->categoria_id, fn ($q, $v) => $q->where('categoria_id', $v))
            ->orderBy('codigo_inventario')
            ->paginate(10)
            ->withQueryString();

        return view('equipos.index', [
            'equipos' => $equipos,
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function create()
    {
        Gate::authorize('create', Equipo::class);

        return view('equipos.create', [
            'equipo' => new Equipo(['estado' => Equipo::DISPONIBLE]),
            'categorias' => Categoria::orderBy('nombre')->get(),
            'laboratorios' => Laboratorio::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Equipo::class);

        $this->normalizar($request);
        $datos = $request->validate($this->reglas());

        $equipo = Equipo::create($datos);
        Bitacora::registrar('equipo_creado', "Equipo {$equipo->codigo_inventario} - {$equipo->nombre}");

        return redirect()->route('equipos.index')->with('ok', 'Equipo registrado correctamente.');
    }

    public function show(Equipo $equipo)
    {
        Gate::authorize('view', $equipo);

        $equipo->load([
            'categoria', 'laboratorio',
            'prestamos' => fn ($q) => $q->with('solicitante')->latest('fecha_salida'),
        ]);

        return view('equipos.show', compact('equipo'));
    }

    public function edit(Equipo $equipo)
    {
        Gate::authorize('update', $equipo);

        return view('equipos.edit', [
            'equipo' => $equipo,
            'categorias' => Categoria::orderBy('nombre')->get(),
            'laboratorios' => Laboratorio::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Equipo $equipo)
    {
        Gate::authorize('update', $equipo);

        $this->normalizar($request);
        $reglas = $this->reglas($equipo);

        // Un equipo prestado no cambia de estado a mano; lo cambia la devolución
        if ($equipo->estado === Equipo::PRESTADO) {
            unset($reglas['estado']);
        }

        $datos = $request->validate($reglas);
        $equipo->update($datos);
        Bitacora::registrar('equipo_editado', "Equipo {$equipo->codigo_inventario}");

        return redirect()->route('equipos.index')->with('ok', 'Equipo actualizado correctamente.');
    }

    /** Baja lógica: no se borra el registro. */
    public function destroy(Equipo $equipo)
    {
        Gate::authorize('delete', $equipo);

        if ($equipo->estado === Equipo::PRESTADO) {
            return back()->with('error', 'No se puede dar de baja un equipo que está prestado.');
        }

        $equipo->update(['estado' => Equipo::BAJA]);
        $equipo->delete(); // SoftDeletes
        Bitacora::registrar('equipo_baja', "Equipo {$equipo->codigo_inventario}");

        return redirect()->route('equipos.index')->with('ok', 'Equipo dado de baja (baja lógica).');
    }

    private function normalizar(Request $request): void
    {
        $request->merge([
            'codigo_inventario' => strtoupper(trim((string) $request->codigo_inventario)),
        ]);
    }

    private function reglas(?Equipo $equipo = null): array
    {
        return [
            'codigo_inventario' => ['required', 'string', 'max:40',
                Rule::unique('equipos', 'codigo_inventario')->ignore($equipo?->id)],
            'nombre' => ['required', 'string', 'max:120'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'marca' => ['nullable', 'string', 'max:80'],
            'modelo' => ['nullable', 'string', 'max:80'],
            'num_serie' => ['nullable', 'string', 'max:80'],
            'laboratorio_id' => ['required', 'exists:laboratorios,id'],
            'estado' => ['required', Rule::in([Equipo::DISPONIBLE, Equipo::MANTENIMIENTO, Equipo::BAJA])],
        ];
    }
}