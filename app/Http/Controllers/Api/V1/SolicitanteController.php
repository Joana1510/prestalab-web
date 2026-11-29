<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SolicitanteResource;
use App\Models\Bitacora;
use App\Models\Solicitante;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SolicitanteController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Solicitante::class);

        $items = Solicitante::query()
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('clave', 'ilike', "%{$v}%")
                ->orWhere('nombre', 'ilike', "%{$v}%")))
            ->when($request->tipo, fn ($q, $v) => $q->where('tipo', $v))
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return SolicitanteResource::collection($items);
    }

    public function show(Solicitante $solicitante)
    {
        Gate::authorize('viewAny', Solicitante::class);

        return new SolicitanteResource($solicitante);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Solicitante::class);

        $s = Solicitante::create($request->validate($this->reglas()));
        Bitacora::registrar('api_solicitante_creado', "Solicitante {$s->clave}");

        return (new SolicitanteResource($s))->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(Request $request, Solicitante $solicitante)
    {
        Gate::authorize('update', $solicitante);

        $solicitante->update($request->validate($this->reglas($solicitante)));
        Bitacora::registrar('api_solicitante_editado', "Solicitante {$solicitante->clave}");

        return new SolicitanteResource($solicitante);
    }

    public function destroy(Solicitante $solicitante)
    {
        Gate::authorize('delete', $solicitante);

        if ($solicitante->prestamos()->abiertos()->exists()) {
            return response()->json(['message' => 'Tiene préstamos sin devolver.'], Response::HTTP_CONFLICT);
        }

        $solicitante->delete();
        Bitacora::registrar('api_solicitante_baja', "Solicitante {$solicitante->clave}");

        return response()->noContent();
    }

    private function reglas(?Solicitante $s = null): array
    {
        return [
            'clave' => ['required', 'string', 'max:30', Rule::unique('solicitantes', 'clave')->ignore($s?->id)],
            'nombre' => ['required', 'string', 'max:120'],
            'tipo' => ['required', Rule::in(['alumno', 'docente'])],
            'grupo' => ['nullable', 'string', 'max:30'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]*$/'],
            'email' => ['nullable', 'email', 'max:150'],
        ];
    }
}