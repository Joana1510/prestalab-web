<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-blue-900">
            {{ $equipo->codigo_inventario }} · {{ $equipo->nombre }}
        </h2>
    </x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <dl class="grid grid-cols-2 gap-4 text-sm md:grid-cols-3">
                    <div><dt class="text-gray-500">Categoría</dt><dd class="font-medium">{{ $equipo->categoria->nombre }}</dd></div>
                    <div><dt class="text-gray-500">Marca / Modelo</dt><dd class="font-medium">{{ $equipo->marca }} {{ $equipo->modelo }}</dd></div>
                    <div><dt class="text-gray-500">No. de serie</dt><dd class="font-medium">{{ $equipo->num_serie ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Laboratorio base</dt><dd class="font-medium">{{ $equipo->laboratorio->nombre }}</dd></div>
                    <div><dt class="text-gray-500">Estado</dt><dd><x-estado-badge :estado="$equipo->estado" /></dd></div>
                </dl>
            </div>

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <h3 class="px-6 pt-4 font-semibold text-blue-900">Historial de préstamos</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-3">Folio</th>
                            <th class="px-6 py-3">Solicitante</th>
                            <th class="px-6 py-3">Salida</th>
                            <th class="px-6 py-3">Devolución</th>
                            <th class="px-6 py-3">Estatus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($equipo->prestamos as $p)
                            <tr>
                                <td class="px-6 py-3 font-mono">
                                    <a href="{{ route('prestamos.show', $p) }}" class="text-blue-900 hover:underline">{{ $p->folio }}</a>
                                </td>
                                <td class="px-6 py-3">{{ $p->solicitante->nombre }}</td>
                                <td class="px-6 py-3">{{ $p->fecha_salida->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-3">{{ $p->fecha_devolucion?->format('d/m/Y H:i') ?? '—' }}</td>
                                <td class="px-6 py-3"><x-estado-badge :estado="$p->estatus" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-6 text-center text-gray-500">Este equipo aún no tiene préstamos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <a href="{{ route('equipos.index') }}" class="text-sm text-gray-600 hover:underline">← Volver al inventario</a>
        </div>
    </div>
</x-app-layout>