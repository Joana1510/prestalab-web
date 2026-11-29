<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-blue-900">Préstamos y devoluciones</h2>
            @can('create', App\Models\Prestamo::class)
                <a href="{{ route('prestamos.create') }}"
                   class="rounded-md bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-emerald-700">
                    Nuevo préstamo
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <x-flash />

            <div class="mb-4 flex flex-wrap gap-2">
                @foreach (['activos' => 'Activos', 'vencidos' => 'Vencidos', 'historial' => 'Historial'] as $clave => $titulo)
                    @php
                        $activa = $tab === $clave;
                        $color = $activa
                            ? ($clave === 'vencidos' ? 'bg-red-600 text-white' : 'bg-emerald-600 text-white')
                            : 'border border-gray-300 bg-white text-blue-900 hover:bg-gray-50';
                    @endphp
                    <a href="{{ route('prestamos.index', ['tab' => $clave, 'q' => request('q')]) }}"
                       class="rounded-full px-4 py-2 text-sm font-medium {{ $color }}">
                        {{ $titulo }} ({{ $conteos[$clave] }})
                    </a>
                @endforeach
            </div>

            <form method="GET" class="mb-4 flex flex-wrap items-end gap-2 rounded-lg bg-white p-4 shadow-sm">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Folio, equipo o solicitante"
                       class="rounded-md border-gray-300 text-sm shadow-sm">
                <button class="rounded-md bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Buscar</button>
                <a href="{{ route('prestamos.index', ['tab' => $tab]) }}" class="px-2 py-2 text-sm text-gray-600 hover:underline">Limpiar</a>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-blue-900 text-left text-xs uppercase tracking-wider text-white">
                        <tr>
                            <th class="px-4 py-3">Folio</th>
                            <th class="px-4 py-3">Equipo</th>
                            <th class="px-4 py-3">Solicitante</th>
                            <th class="px-4 py-3">Lugar</th>
                            <th class="px-4 py-3">Salida</th>
                            <th class="px-4 py-3">Límite</th>
                            @if ($tab === 'historial')
                                <th class="px-4 py-3">Devolución</th>
                            @endif
                            <th class="px-4 py-3">Estatus</th>
                            <th class="px-4 py-3 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($prestamos as $p)
                            <tr class="{{ $p->estatus === 'vencido' ? 'bg-red-50' : '' }}">
                                <td class="px-4 py-3 font-mono font-semibold">
                                    <a href="{{ route('prestamos.show', $p) }}" class="text-blue-900 hover:underline">{{ $p->folio }}</a>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-mono">{{ $p->equipo->codigo_inventario }}</span>
                                    <span class="text-gray-500">{{ $p->equipo->nombre }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $p->solicitante->nombre }}
                                    <span class="block text-xs text-gray-500">{{ $p->solicitante->clave }}</span></td>
                                <td class="px-4 py-3">{{ $p->lugar_uso }}</td>
                                <td class="px-4 py-3">{{ $p->fecha_salida->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 {{ $p->estatus === 'vencido' ? 'font-semibold text-red-700' : '' }}">
                                    {{ $p->fecha_limite->format('d/m/Y H:i') }}</td>
                                @if ($tab === 'historial')
                                    <td class="px-4 py-3">{{ $p->fecha_devolucion?->format('d/m/Y H:i') ?? '—' }}</td>
                                @endif
                                <td class="px-4 py-3"><x-estado-badge :estado="$p->estatus" /></td>
                                <td class="space-x-3 px-4 py-3 text-right">
                                    <a href="{{ route('prestamos.show', $p) }}" class="text-blue-900 hover:underline">Ver</a>
                                    @can('create', App\Models\Prestamo::class)
                                        <a href="{{ route('prestamos.comprobante', $p) }}" target="_blank" class="text-gray-600 hover:underline">Comprobante</a>
                                    @endcan
                                    @if ($p->estaAbierto())
                                        @can('devolver', $p)
                                            <a href="{{ route('prestamos.devolver', $p) }}" class="font-semibold text-emerald-700 hover:underline">Devolver</a>
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">No hay préstamos en esta pestaña.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $prestamos->links() }}</div>
        </div>
    </div>
</x-app-layout>