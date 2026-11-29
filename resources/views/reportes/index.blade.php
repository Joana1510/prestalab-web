<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-blue-900">Reportes</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            <form method="GET" class="flex flex-wrap items-end gap-2 rounded-lg bg-white p-4 shadow-sm">
                <div>
                    <label class="block text-xs text-gray-500">Desde</label>
                    <input type="date" name="desde" value="{{ $desde }}" class="rounded-md border-gray-300 text-sm shadow-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-500">Hasta</label>
                    <input type="date" name="hasta" value="{{ $hasta }}" class="rounded-md border-gray-300 text-sm shadow-sm">
                </div>
                <button class="rounded-md bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Filtrar</button>
                <a href="{{ route('reportes.index') }}" class="px-2 py-2 text-sm text-gray-600 hover:underline">Limpiar</a>
                @if ($errors->any())
                    <p class="w-full text-sm text-red-700">{{ $errors->first() }}</p>
                @endif
            </form>

            {{-- Más solicitados --}}
            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <h3 class="px-6 pt-4 font-semibold text-blue-900">Equipos más solicitados (top 10)</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-blue-900 text-left text-xs uppercase tracking-wider text-white">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Código</th>
                            <th class="px-6 py-3">Equipo</th>
                            <th class="px-6 py-3">Categoría</th>
                            <th class="px-6 py-3 text-right">Préstamos</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($masSolicitados as $i => $fila)
                            <tr>
                                <td class="px-6 py-3">{{ $i + 1 }}</td>
                                <td class="px-6 py-3 font-mono font-semibold">{{ $fila->equipo->codigo_inventario }}</td>
                                <td class="px-6 py-3">{{ $fila->equipo->nombre }}</td>
                                <td class="px-6 py-3">{{ $fila->equipo->categoria->nombre ?? '—' }}</td>
                                <td class="px-6 py-3 text-right font-semibold text-emerald-700">{{ $fila->total }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-6 text-center text-gray-500">Sin datos en este periodo.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Devoluciones tardías --}}
            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <h3 class="px-6 pt-4 font-semibold text-red-700">Devoluciones tardías ({{ $tardias->count() }})</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-blue-900 text-left text-xs uppercase tracking-wider text-white">
                        <tr>
                            <th class="px-6 py-3">Folio</th>
                            <th class="px-6 py-3">Equipo</th>
                            <th class="px-6 py-3">Solicitante</th>
                            <th class="px-6 py-3">Hora límite</th>
                            <th class="px-6 py-3">Devuelto</th>
                            <th class="px-6 py-3">Retraso</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($tardias as $p)
                            @php
                                $min = (int) abs($p->fecha_limite->diffInMinutes($p->fecha_devolucion));
                                $retraso = intdiv($min, 60).' h '.($min % 60).' min';
                            @endphp
                            <tr>
                                <td class="px-6 py-3 font-mono">
                                    <a href="{{ route('prestamos.show', $p) }}" class="text-blue-900 hover:underline">{{ $p->folio }}</a>
                                </td>
                                <td class="px-6 py-3">{{ $p->equipo->codigo_inventario }} · {{ $p->equipo->nombre }}</td>
                                <td class="px-6 py-3">{{ $p->solicitante->nombre }}</td>
                                <td class="px-6 py-3">{{ $p->fecha_limite->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-3">{{ $p->fecha_devolucion->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-3 font-semibold text-red-700">{{ $retraso }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-6 text-center text-gray-500">No hay devoluciones tardías en este periodo.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="text-xs text-gray-500">La exportación a PDF queda como mejora futura.</p>
        </div>
    </div>
</x-app-layout>