<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EquipoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'codigo_inventario' => $this->codigo_inventario,
            'nombre' => $this->nombre,
            'categoria' => $this->categoria?->nombre,
            'marca' => $this->marca,
            'modelo' => $this->modelo,
            'num_serie' => $this->num_serie,
            'laboratorio' => $this->laboratorio?->nombre,
            'estado' => $this->estado,
        ];
    }
}