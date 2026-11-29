<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Solicitante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SolicitanteController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Solicitante::class);

        $solicitantes = Solicitante::query()
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('clave', 'ilike', "%{$v}%")
                ->orWhere('nombre', 'ilike', "%{$v}%")))
            ->when($request->tipo, fn ($q, $v) => $q->where('tipo', $v))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('solicitantes.index', compact('solicitantes'));
    }

    public function create()
    {
        Gate::authorize('create', Solicitante::class);

        return view('solicitantes.create', ['solicitante' => new Solicitante(['tipo' => 'alumno'])]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Solicitante::class);

        $datos = $request->validate($this->reglas());
        $solicitante = Solicitante::create($datos);
        Bitacora::registrar('solicitante_creado', "Solicitante {$solicitante->clave} - {$solicitante->nombre}");

        return redirect()->route('solicitantes.index')->with('ok', 'Solicitante registrado correctamente.');
    }

    public function edit(Solicitante $solicitante)
    {
        Gate::authorize('update', $solicitante);

        return view('solicitantes.edit', compact('solicitante'));
    }

    public function update(Request $request, Solicitante $solicitante)
    {
        Gate::authorize('update', $solicitante);

        $solicitante->update($request->validate($this->reglas($solicitante)));
        Bitacora::registrar('solicitante_editado', "Solicitante {$solicitante->clave}");

        return redirect()->route('solicitantes.index')->with('ok', 'Solicitante actualizado correctamente.');
    }

    /** Baja lógica. No se permite si tiene préstamos abiertos. */
    public function destroy(Solicitante $solicitante)
    {
        Gate::authorize('delete', $solicitante);

        if ($solicitante->prestamos()->abiertos()->exists()) {
            return back()->with('error', 'No se puede dar de baja: el solicitante tiene préstamos sin devolver.');
        }

        $solicitante->delete();
        Bitacora::registrar('solicitante_baja', "Solicitante {$solicitante->clave}");

        return redirect()->route('solicitantes.index')->with('ok', 'Solicitante dado de baja (baja lógica).');
    }

    private function reglas(?Solicitante $solicitante = null): array
    {
        return [
            'clave' => ['required', 'string', 'max:30',
                Rule::unique('solicitantes', 'clave')->ignore($solicitante?->id)],
            'nombre' => ['required', 'string', 'max:120'],
            'tipo' => ['required', Rule::in(['alumno', 'docente'])],
            'grupo' => ['nullable', 'string', 'max:30'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]*$/'],
            'email' => ['nullable', 'email', 'max:150'],
        ];
    }
}