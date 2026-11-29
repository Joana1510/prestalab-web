<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-blue-900">Solicitantes</h2>
            @can('create', App\Models\Solicitante::class)
                <a href="{{ route('solicitantes.create') }}"
                   class="rounded-md bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-emerald-700">
                    Nuevo solicitante
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 flex flex-wrap items-end gap-2 rounded-lg bg-white p-4 shadow-sm">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Matrícula, no. de empleado o nombre"
                       class="rounded-md border-gray-300 text-sm shadow-sm">
                <select name="tipo" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Alumnos y docentes</option>
                    <option value="alumno" @selected(request('tipo') === 'alumno')>Alumnos</option>
                    <option value="docente" @selected(request('tipo') === 'docente')>Docentes</option>
                </select>
                <button class="rounded-md bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Filtrar</button>
                <a href="{{ route('solicitantes.index') }}" class="px-2 py-2 text-sm text-gray-600 hover:underline">Limpiar</a>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-blue-900 text-left text-xs uppercase tracking-wider text-white">
                        <tr>
                            <th class="px-4 py-3">Clave</th>
                            <th class="px-4 py-3">Nombre</th>
                            <th class="px-4 py-3">Tipo</th>
                            <th class="px-4 py-3">Grupo</th>
                            <th class="px-4 py-3">Teléfono</th>
                            <th class="px-4 py-3 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($solicitantes as $s)
                            <tr>
                                <td class="px-4 py-3 font-mono font-semibold">{{ $s->clave }}</td>
                                <td class="px-4 py-3">{{ $s->nombre }}</td>
                                <td class="px-4 py-3">{{ ucfirst($s->tipo) }}</td>
                                <td class="px-4 py-3">{{ $s->grupo ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $s->telefono ?? '—' }}</td>
                                <td class="space-x-3 px-4 py-3 text-right">
                                    @can('update', $s)
                                        <a href="{{ route('solicitantes.edit', $s) }}" class="text-emerald-700 hover:underline">Editar</a>
                                    @endcan
                                    @can('delete', $s)
                                        <form method="POST" action="{{ route('solicitantes.destroy', $s) }}" class="inline"
                                              onsubmit="return confirm('¿Dar de baja a {{ $s->nombre }}?')">
                                            @csrf @method('DELETE')
                                            <button class="text-gray-600 hover:underline">Baja</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No hay solicitantes que coincidan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $solicitantes->links() }}</div>
        </div>
    </div>
</x-app-layout>