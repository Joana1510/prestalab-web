<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-blue-900">
            Devolución · {{ $prestamo->folio }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-6 sm:px-6 lg:px-8">
            <x-flash />

            @if ($prestamo->estaVencido())
                <div class="rounded-md border border-red-300 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">
                    Atención: este préstamo venció {{ $prestamo->fecha_limite->diffForHumans() }}.
                    Se registrará como <u>devuelto tarde</u>.
                </div>
            @endif

            <div class="rounded-lg bg-white p-6 text-sm shadow-sm">
                <p><span class="text-gray-500">Equipo:</span>
                    <strong>{{ $prestamo->equipo->codigo_inventario }}</strong> · {{ $prestamo->equipo->nombre }}</p>
                <p><span class="text-gray-500">Solicitante:</span>
                    <strong>{{ $prestamo->solicitante->nombre }}</strong> ({{ $prestamo->solicitante->clave }})</p>
                <p><span class="text-gray-500">Salida:</span> {{ $prestamo->fecha_salida->format('d/m/Y H:i') }}
                    · <span class="text-gray-500">Límite:</span> {{ $prestamo->fecha_limite->format('d/m/Y H:i') }}
                    · <span class="text-gray-500">Lugar:</span> {{ $prestamo->lugar_uso }}</p>
                @if ($prestamo->observaciones)
                    <p class="mt-2 whitespace-pre-line"><span class="text-gray-500">Observaciones de salida:</span> {{ $prestamo->observaciones }}</p>
                @endif
            </div>

            <form method="POST" action="{{ route('prestamos.devolucion', $prestamo) }}" enctype="multipart/form-data"
                  class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
                @csrf

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <h3 class="mb-2 text-sm font-semibold text-blue-900">Foto de salida</h3>
                        <img src="{{ route('prestamos.foto', [$prestamo, 'salida']) }}" alt="Foto de salida"
                             class="max-h-72 w-full rounded-md border object-contain">
                    </div>

                    <div x-data="{ src: null }">
                        <h3 class="mb-2 text-sm font-semibold text-blue-900">Foto de llegada</h3>
                        <input id="foto_devolucion" name="foto_devolucion" type="file" required
                               accept="image/jpeg,image/png" capture="environment"
                               @change="src = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                               class="block w-full text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-blue-900 file:px-4 file:py-2 file:text-white hover:file:bg-blue-800">
                        <p class="mt-1 text-xs text-gray-500">JPG o PNG, máx. 2 MB.</p>
                        <template x-if="src">
                            <img :src="src" alt="Vista previa" class="mt-3 max-h-60 rounded-md border">
                        </template>
                        <x-input-error :messages="$errors->get('foto_devolucion')" class="mt-2" />
                    </div>
                </div>

                <div x-data="{ estado: '{{ old('estado_devolucion', 'bueno') }}' }" class="space-y-4">
                    <div>
                        <x-input-label for="estado_devolucion" value="Estado al recibir" />
                        <select id="estado_devolucion" name="estado_devolucion" x-model="estado" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 md:w-1/2">
                            <option value="bueno">Bueno</option>
                            <option value="dano">Con daño</option>
                        </select>
                        <x-input-error :messages="$errors->get('estado_devolucion')" class="mt-2" />
                    </div>

                    <div x-show="estado === 'dano'" x-cloak
                         class="rounded-md border border-red-300 bg-red-50 px-4 py-2 text-sm text-red-800">
                        El equipo pasará a <strong>mantenimiento</strong>. Describe el daño en las observaciones.
                    </div>

                    <div>
                        <x-input-label for="observaciones" value="Observaciones de devolución" />
                        <textarea id="observaciones" name="observaciones" rows="3" maxlength="500"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('observaciones') }}</textarea>
                        <x-input-error :messages="$errors->get('observaciones')" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button class="rounded-md bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Confirmar devolución</button>
                    <a href="{{ route('prestamos.index') }}" class="text-sm text-gray-600 hover:underline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>