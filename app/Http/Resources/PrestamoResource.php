<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PrestamoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'folio' => $this->folio,
            'estatus' => $this->estatusActual(),
            'equipo' => $this->whenLoaded('equipo', fn () => [
                'id' => $this->equipo->id,
                'codigo_inventario' => $this->equipo->codigo_inventario,
                'nombre' => $this->equipo->nombre,
            ]),
            'solicitante' => $this->whenLoaded('solicitante', fn () => [
                'id' => $this->solicitante->id,
                'clave' => $this->solicitante->clave,
                'nombre' => $this->solicitante->nombre,
                'tipo' => $this->solicitante->tipo,
            ]),
            'lugar_uso' => $this->lugar_uso,
            'fecha_salida' => $this->fecha_salida?->toIso8601String(),
            'fecha_limite' => $this->fecha_limite?->toIso8601String(),
            'fecha_devolucion' => $this->fecha_devolucion?->toIso8601String(),
            'estado_salida' => $this->estado_salida,
            'estado_devolucion' => $this->estado_devolucion,
            'observaciones' => $this->observaciones,
            // Las fotos son privadas: se piden con el token en estas URLs
            'foto_salida_url' => $this->foto_salida
                ? url("/api/v1/prestamos/{$this->id}/foto/salida") : null,
            'foto_devolucion_url' => $this->foto_devolucion
                ? url("/api/v1/prestamos/{$this->id}/foto/devolucion") : null,
        ];
    }
}