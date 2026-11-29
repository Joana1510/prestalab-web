<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-blue-900">Inventario de equipos</h2>
            @can('create', App\Models\Equipo::class)
                <a href="{{ route('equipos.create') }}"
                   class="rounded-md bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-emerald-700">
                    Nuevo equipo
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 flex flex-wrap items-end gap-2 rounded-lg bg-white p-4 shadow-sm">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Código, nombre o serie"
                       class="rounded-md border-gray-300 text-sm shadow-sm">
                <select name="estado" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Todos los estados</option>
                    @foreach (['disponible', 'prestado', 'mantenimiento', 'baja'] as $e)
                        <option value="{{ $e }}" @selected(request('estado') === $e)>{{ ucfirst($e) }}</option>
                    @endforeach
                </select>
                <select name="categoria_id" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Todas las categorías</option>
                    @foreach ($categorias as $c)
                        <option value="{{ $c->id }}" @selected(request('categoria_id') == $c->id)>{{ $c->nombre }}</option>
                    @endforeach
                </select>
                <button class="rounded-md bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Filtrar</button>
                <a href="{{ route('equipos.index') }}" class="px-2 py-2 text-sm text-gray-600 hover:underline">Limpiar</a>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-blue-900 text-left text-xs uppercase tracking-wider text-white">
                        <tr>
                            <th class="px-4 py-3">Código</th>
                            <th class="px-4 py-3">Nombre</th>
                            <th class="px-4 py-3">Categoría</th>
                            <th class="px-4 py-3">Marca / Modelo</th>
                            <th class="px-4 py-3">Laboratorio base</th>
                            <th class="px-4 py-3">Estado</th>
                            <th class="px-4 py-3 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($equipos as $equipo)
                            <tr>
                                <td class="px-4 py-3 font-mono font-semibold">{{ $equipo->codigo_inventario }}</td>
                                <td class="px-4 py-3">{{ $equipo->nombre }}</td>
                                <td class="px-4 py-3">{{ $equipo->categoria->nombre }}</td>
                                <td class="px-4 py-3">{{ $equipo->marca }} {{ $equipo->modelo }}</td>
                                <td class="px-4 py-3">{{ $equipo->laboratorio->nombre }}</td>
                                <td class="px-4 py-3"><x-estado-badge :estado="$equipo->estado" /></td>
                                <td class="space-x-3 px-4 py-3 text-right">
                                    <a href="{{ route('equipos.show', $equipo) }}" class="text-blue-900 hover:underline">Ver</a>
                                    @can('create', App\Models\Prestamo::class)
                                        @if ($equipo->estado === 'disponible')
                                            <a href="{{ route('prestamos.create', ['equipo' => $equipo->codigo_inventario]) }}"
                                               class="font-semibold text-emerald-700 hover:underline">Prestar</a>
                                        @endif
                                    @endcan
                                    @can('update', $equipo)
                                        <a href="{{ route('equipos.edit', $equipo) }}" class="text-emerald-700 hover:underline">Editar</a>
                                    @endcan
                                    @can('delete', $equipo)
                                        <form method="POST" action="{{ route('equipos.destroy', $equipo) }}" class="inline"
                                              onsubmit="return confirm('¿Dar de baja el equipo {{ $equipo->codigo_inventario }}?')">
                                            @csrf @method('DELETE')
                                            <button class="text-gray-600 hover:underline">Baja</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No hay equipos que coincidan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $equipos->links() }}</div>
        </div>
    </div>
</x-app-layout>