<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SolicitanteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'clave' => $this->clave,
            'nombre' => $this->nombre,
            'tipo' => $this->tipo,
            'grupo' => $this->grupo,
            'telefono' => $this->telefono,
            'email' => $this->email,
        ];
    }
}