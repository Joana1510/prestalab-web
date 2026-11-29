@props(['estado'])
@php
    $clases = match ($estado) {
        'disponible' => 'bg-emerald-100 text-emerald-800',
        'prestado', 'activo' => 'bg-blue-100 text-blue-900',
        'mantenimiento' => 'bg-amber-100 text-amber-800',
        'vencido' => 'bg-red-100 text-red-800',
        'devuelto' => 'bg-emerald-100 text-emerald-800',
        'devuelto_tarde' => 'bg-red-50 text-red-700',
        default => 'bg-gray-200 text-gray-700',
    };
@endphp
<span class="rounded-full px-2 py-1 text-xs font-medium {{ $clases }}">{{ ucfirst(str_replace('_', ' ', $estado)) }}</span>