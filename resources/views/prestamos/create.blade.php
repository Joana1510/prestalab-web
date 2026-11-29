<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-blue-900">Nuevo préstamo</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <x-flash />

            <form method="POST" action="{{ route('prestamos.store') }}" enctype="multipart/form-data"
                  class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
                @csrf

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <x-input-label for="codigo_inventario" value="Código de inventario del equipo" />
                        <x-text-input id="codigo_inventario" name="codigo_inventario" list="equipos-list"
                                      class="mt-1 block w-full uppercase" autocomplete="off"
                                      :value="old('codigo_inventario', $codigo)" placeholder="Ej. PRY-001" required />
                        <datalist id="equipos-list">
                            @foreach ($equipos as $e)
                                <option value="{{ $e->codigo_inventario }}">{{ $e->nombre }}</option>
                            @endforeach
                        </datalist>
                        <p class="mt-1 text-xs text-gray-500">Escribe el código o elígelo de la lista (solo equipos disponibles).</p>
                        <x-input-error :messages="$errors->get('codigo_inventario')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="clave" value="Matrícula o No. de empleado" />
                        <x-text-input id="clave" name="clave" list="solicitantes-list"
                                      class="mt-1 block w-full" autocomplete="off"
                                      :value="old('clave')" required />
                        <datalist id="solicitantes-list">
                            @foreach ($solicitantes as $s)
                                <option value="{{ $s->clave }}">{{ $s->nombre }} · {{ ucfirst($s->tipo) }}{{ $s->grupo ? ' · '.$s->grupo : '' }}</option>
                            @endforeach
                        </datalist>
                        <p class="mt-1 text-xs text-gray-500">
                            ¿No existe? <a href="{{ route('solicitantes.create') }}" class="text-blue-900 underline">Dar de alta solicitante</a>
                        </p>
                        <x-input-error :messages="$errors->get('clave')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="lugar_uso" value="Lugar de uso" />
                        <select id="lugar_uso" name="lugar_uso" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">Selecciona…</option>
                            @foreach ($lugares as $l)
                                <option value="{{ $l }}" @selected(old('lugar_uso') === $l)>{{ $l }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('lugar_uso')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="fecha_limite" value="Hora límite de devolución" />
                        <x-text-input id="fecha_limite" name="fecha_limite" type="datetime-local"
                                      class="mt-1 block w-full"
                                      :value="old('fecha_limite', now()->addHours(2)->format('Y-m-d\TH:i'))" required />
                        <x-input-error :messages="$errors->get('fecha_limite')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="estado_salida" value="Estado del equipo al salir" />
                        <select id="estado_salida" name="estado_salida" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="bueno" @selected(old('estado_salida', 'bueno') === 'bueno')>Bueno</option>
                            <option value="regular" @selected(old('estado_salida') === 'regular')>Regular (detalles menores, anótalos)</option>
                        </select>
                        <x-input-error :messages="$errors->get('estado_salida')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="observaciones" value="Observaciones (opcional)" />
                    <textarea id="observaciones" name="observaciones" rows="2" maxlength="500"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                              placeholder="Ej. Incluye cable HDMI y control remoto">{{ old('observaciones') }}</textarea>
                    <x-input-error :messages="$errors->get('observaciones')" class="mt-2" />
                </div>

                <div x-data="{ src: null }">
                    <x-input-label for="foto_salida" value="Foto de salida (JPG o PNG, máx. 2 MB)" />
                    <input id="foto_salida" name="foto_salida" type="file" required
                           accept="image/jpeg,image/png" capture="environment"
                           @change="src = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                           class="mt-1 block w-full text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-blue-900 file:px-4 file:py-2 file:text-white hover:file:bg-blue-800">
                    <template x-if="src">
                        <img :src="src" alt="Vista previa" class="mt-3 max-h-64 rounded-md border">
                    </template>
                    <x-input-error :messages="$errors->get('foto_salida')" class="mt-2" />
                </div>

                <div class="flex items-center gap-3">
                    <button class="rounded-md bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Guardar préstamo</button>
                    <a href="{{ route('prestamos.index') }}" class="text-sm text-gray-600 hover:underline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>