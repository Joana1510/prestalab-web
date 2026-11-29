@php
    $selectClase = 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500';
    $prestado = $equipo->exists && $equipo->estado === 'prestado';
@endphp

<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <x-input-label for="codigo_inventario" value="Código de inventario" />
        <x-text-input id="codigo_inventario" name="codigo_inventario" class="mt-1 block w-full uppercase"
                      :value="old('codigo_inventario', $equipo->codigo_inventario)" required />
        <x-input-error :messages="$errors->get('codigo_inventario')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="nombre" value="Nombre" />
        <x-text-input id="nombre" name="nombre" class="mt-1 block w-full" :value="old('nombre', $equipo->nombre)" required />
        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="categoria_id" value="Categoría" />
        <select id="categoria_id" name="categoria_id" class="{{ $selectClase }}" required>
            <option value="">Selecciona...</option>
            @foreach ($categorias as $c)
                <option value="{{ $c->id }}" @selected(old('categoria_id', $equipo->categoria_id) == $c->id)>{{ $c->nombre }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('categoria_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="laboratorio_id" value="Laboratorio base" />
        <select id="laboratorio_id" name="laboratorio_id" class="{{ $selectClase }}" required>
            <option value="">Selecciona...</option>
            @foreach ($laboratorios as $l)
                <option value="{{ $l->id }}" @selected(old('laboratorio_id', $equipo->laboratorio_id) == $l->id)>{{ $l->nombre }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('laboratorio_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="marca" value="Marca" />
        <x-text-input id="marca" name="marca" class="mt-1 block w-full" :value="old('marca', $equipo->marca)" />
        <x-input-error :messages="$errors->get('marca')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="modelo" value="Modelo" />
        <x-text-input id="modelo" name="modelo" class="mt-1 block w-full" :value="old('modelo', $equipo->modelo)" />
        <x-input-error :messages="$errors->get('modelo')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="num_serie" value="Número de serie" />
        <x-text-input id="num_serie" name="num_serie" class="mt-1 block w-full" :value="old('num_serie', $equipo->num_serie)" />
        <x-input-error :messages="$errors->get('num_serie')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="estado" value="Estado" />
        @if ($prestado)
            <p class="mt-2 text-sm text-gray-600">Prestado (cambia automáticamente al registrar la devolución).</p>
        @else
            <select id="estado" name="estado" class="{{ $selectClase }}" required>
                @foreach (['disponible', 'mantenimiento', 'baja'] as $e)
                    <option value="{{ $e }}" @selected(old('estado', $equipo->estado) === $e)>{{ ucfirst($e) }}</option>
                @endforeach
            </select>
        @endif
        <x-input-error :messages="$errors->get('estado')" class="mt-2" />
    </div>
</div>

<div class="mt-6 flex items-center gap-4">
    <button class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Guardar</button>
    <a href="{{ route('equipos.index') }}" class="text-sm text-gray-600 hover:underline">Cancelar</a>
</div>