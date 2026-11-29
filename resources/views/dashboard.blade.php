<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-blue-900">Tablero</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            {{-- Contadores --}}
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-lg border-l-4 border-emerald-600 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Disponibles</p>
                    <p class="text-3xl font-bold text-emerald-700">{{ $contadores['disponibles'] }}</p>
                </div>
                <div class="rounded-lg border-l-4 border-blue-900 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Prestados</p>
                    <p class="text-3xl font-bold text-blue-900">{{ $contadores['prestados'] }}</p>
                </div>
                <div class="rounded-lg border-l-4 border-red-600 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Vencidos</p>
                    <p class="text-3xl font-bold text-red-700">{{ $contadores['vencidos'] }}</p>
                </div>
                <div class="rounded-lg border-l-4 border-amber-500 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">En mantenimiento</p>
                    <p class="text-3xl font-bold text-amber-700">{{ $contadores['mantenimiento'] }}</p>
                </div>
            </div>

            {{-- Vencidos --}}
            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <h3 class="px-6 pt-4 font-semibold text-red-700">Préstamos vencidos</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-3">Folio</th>
                            <th class="px-6 py-3">Equipo</th>
                            <th class="px-6 py-3">Solicitante</th>
                            <th class="px-6 py-3">Lugar</th>
                            <th class="px-6 py-3">Hora límite</th>
                            <th class="px-6 py-3 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-red-100">
                        @forelse ($vencidos as $p)
                            <tr class="bg-red-50 text-red-900">
                                <td class="px-6 py-3 font-mono font-semibold">{{ $p->folio }}</td>
                                <td class="px-6 py-3">{{ $p->equipo->codigo_inventario }} · {{ $p->equipo->nombre }}</td>
                                <td class="px-6 py-3">{{ $p->solicitante->nombre }}</td>
                                <td class="px-6 py-3">{{ $p->lugar_uso }}</td>
                                <td class="px-6 py-3 font-semibold">{{ $p->fecha_limite->format('d/m/Y H:i') }}
                                    <span class="block text-xs font-normal">{{ $p->fecha_limite->diffForHumans() }}</span>
                                </td>
                                <td class="space-x-3 px-6 py-3 text-right">
                                    <a href="{{ route('prestamos.show', $p) }}" class="underline">Ver</a>
                                    @can('registrar-prestamos')
                                        <a href="{{ route('prestamos.devolver', $p) }}" class="font-semibold underline">Devolver</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-6 text-center text-gray-500">No hay préstamos vencidos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Últimos movimientos --}}
            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <h3 class="px-6 pt-4 font-semibold text-blue-900">Últimos préstamos</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recientes as $p)
                            <tr>
                                <td class="px-6 py-3 font-mono">{{ $p->folio }}</td>
                                <td class="px-6 py-3">{{ $p->equipo->nombre }}</td>
                                <td class="px-6 py-3">{{ $p->solicitante->nombre }}</td>
                                <td class="px-6 py-3">{{ $p->fecha_salida->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-3"><x-estado-badge :estado="$p->estatus" /></td>
                                <td class="px-6 py-3 text-right">
                                    <a href="{{ route('prestamos.show', $p) }}" class="text-blue-900 hover:underline">Ver</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-6 py-6 text-center text-gray-500">Aún no hay préstamos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @can('registrar-prestamos')
                <a href="{{ route('prestamos.create') }}"
                   class="inline-block rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                    Registrar préstamo
                </a>
            @endcan
        </div>
    </div>
</x-app-layout>