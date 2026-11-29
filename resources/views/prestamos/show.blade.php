<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-blue-900">Préstamo {{ $prestamo->folio }}</h2>
            <x-estado-badge :estado="$prestamo->estatusActual()" />
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            <x-flash />

            @if ($prestamo->estaVencido())
                <div class="rounded-md border border-red-300 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">
                    Préstamo vencido: la hora límite fue {{ $prestamo->fecha_limite->format('d/m/Y H:i') }}
                    ({{ $prestamo->fecha_limite->diffForHumans() }}).
                </div>
            @endif

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <dl class="grid grid-cols-2 gap-4 text-sm md:grid-cols-3">
                    <div><dt class="text-gray-500">Equipo</dt>
                        <dd class="font-medium">
                            <a href="{{ route('equipos.show', $prestamo->equipo) }}" class="text-blue-900 hover:underline">
                                {{ $prestamo->equipo->codigo_inventario }}</a> · {{ $prestamo->equipo->nombre }}</dd></div>
                    <div><dt class="text-gray-500">Solicitante</dt>
                        <dd class="font-medium">{{ $prestamo->solicitante->nombre }} ({{ $prestamo->solicitante->clave }})</dd></div>
                    <div><dt class="text-gray-500">Lugar de uso</dt><dd class="font-medium">{{ $prestamo->lugar_uso }}</dd></div>
                    <div><dt class="text-gray-500">Salida</dt><dd class="font-medium">{{ $prestamo->fecha_salida->format('d/m/Y H:i') }}</dd></div>
                    <div><dt class="text-gray-500">Hora límite</dt><dd class="font-medium">{{ $prestamo->fecha_limite->format('d/m/Y H:i') }}</dd></div>
                    <div><dt class="text-gray-500">Devolución</dt><dd class="font-medium">{{ $prestamo->fecha_devolucion?->format('d/m/Y H:i') ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Estado al salir</dt><dd class="font-medium">{{ ucfirst($prestamo->estado_salida) }}</dd></div>
                    <div><dt class="text-gray-500">Estado al regresar</dt>
                        <dd class="font-medium {{ $prestamo->estado_devolucion === 'dano' ? 'text-red-700' : '' }}">
                            {{ $prestamo->estado_devolucion ? ($prestamo->estado_devolucion === 'dano' ? 'Con daño' : 'Bueno') : '—' }}</dd></div>
                    <div><dt class="text-gray-500">Registró salida / devolución</dt>
                        <dd class="font-medium">{{ $prestamo->usuarioSalida->name }} / {{ $prestamo->usuarioDevolucion?->name ?? '—' }}</dd></div>
                </dl>

                @if ($prestamo->observaciones)
                    <div class="mt-4 text-sm">
                        <dt class="text-gray-500">Observaciones</dt>
                        <dd class="whitespace-pre-line font-medium">{{ $prestamo->observaciones }}</dd>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="rounded-lg bg-white p-4 shadow-sm">
                    <h3 class="mb-2 text-sm font-semibold text-blue-900">Foto de salida</h3>
                    <a href="{{ route('prestamos.foto', [$prestamo, 'salida']) }}" target="_blank">
                        <img src="{{ route('prestamos.foto', [$prestamo, 'salida']) }}" alt="Foto de salida"
                             class="max-h-96 w-full rounded-md border object-contain">
                    </a>
                </div>
                <div class="rounded-lg bg-white p-4 shadow-sm">
                    <h3 class="mb-2 text-sm font-semibold text-blue-900">Foto de devolución</h3>
                    @if ($prestamo->foto_devolucion)
                        <a href="{{ route('prestamos.foto', [$prestamo, 'devolucion']) }}" target="_blank">
                            <img src="{{ route('prestamos.foto', [$prestamo, 'devolucion']) }}" alt="Foto de devolución"
                                 class="max-h-96 w-full rounded-md border object-contain">
                        </a>
                    @else
                        <div class="flex h-48 items-center justify-center rounded-md border border-dashed text-sm text-gray-500">
                            Aún no se devuelve
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                @can('create', App\Models\Prestamo::class)
                    <a href="{{ route('prestamos.comprobante', $prestamo) }}" target="_blank"
                       class="rounded-md bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Comprobante / PDF</a>
                @endcan
                @if ($prestamo->estaAbierto())
                    @can('devolver', $prestamo)
                        <a href="{{ route('prestamos.devolver', $prestamo) }}"
                           class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Registrar devolución</a>
                    @endcan
                @endif
                <a href="{{ route('prestamos.index') }}" class="text-sm text-gray-600 hover:underline">← Volver a préstamos</a>
            </div>
        </div>
    </div>
</x-app-layout>