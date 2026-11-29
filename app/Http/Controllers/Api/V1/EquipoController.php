<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\EquipoResource;
use App\Models\Bitacora;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
                ->orWhere('nombre', 'ilike', "%{$v}%")))
            ->when($request->estado, fn ($q, $v) => $q->where('estado', $v))
            ->orderBy('codigo_inventario')
            ->paginate(15)
            ->withQueryString();

        return EquipoResource::collection($equipos);
    }

    public function show(Equipo $equipo)
    {
        Gate::authorize('view', $equipo);

        return new EquipoResource($equipo->load(['categoria', 'laboratorio']));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Equipo::class);

        $request->merge(['codigo_inventario' => strtoupper(trim((string) $request->codigo_inventario))]);
        $equipo = Equipo::create($request->validate($this->reglas()));
        Bitacora::registrar('api_equipo_creado', "Equipo {$equipo->codigo_inventario}");

        return (new EquipoResource($equipo->load(['categoria', 'laboratorio'])))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(Request $request, Equipo $equipo)
    {
        Gate::authorize('update', $equipo);

        $request->merge(['codigo_inventario' => strtoupper(trim((string) $request->codigo_inventario))]);
        $reglas = $this->reglas($equipo);
        if ($equipo->estado === Equipo::PRESTADO) {
            unset($reglas['estado']);
        }
        $equipo->update($request->validate($reglas));
        Bitacora::registrar('api_equipo_editado', "Equipo {$equipo->codigo_inventario}");

        return new EquipoResource($equipo->load(['categoria', 'laboratorio']));
    }

    public function destroy(Equipo $equipo)
    {
        Gate::authorize('delete', $equipo);

        if ($equipo->estado === Equipo::PRESTADO) {
            return response()->json(['message' => 'No se puede dar de baja un equipo prestado.'], Response::HTTP_CONFLICT);
        }

        $equipo->update(['estado' => Equipo::BAJA]);
        $equipo->delete();
        Bitacora::registrar('api_equipo_baja', "Equipo {$equipo->codigo_inventario}");

        return response()->noContent();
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