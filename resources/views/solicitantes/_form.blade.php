<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <x-input-label for="clave" value="Matrícula (alumno) o No. de empleado (docente)" />
        <x-text-input id="clave" name="clave" class="mt-1 block w-full" :value="old('clave', $solicitante->clave)" required />
        <x-input-error :messages="$errors->get('clave')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="nombre" value="Nombre completo" />
        <x-text-input id="nombre" name="nombre" class="mt-1 block w-full" :value="old('nombre', $solicitante->nombre)" required />
        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="tipo" value="Tipo" />
        <select id="tipo" name="tipo" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
            <option value="alumno" @selected(old('tipo', $solicitante->tipo) === 'alumno')>Alumno</option>
            <option value="docente" @selected(old('tipo', $solicitante->tipo) === 'docente')>Docente</option>
        </select>
        <x-input-error :messages="$errors->get('tipo')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="grupo" value="Grupo (alumnos)" />
        <x-text-input id="grupo" name="grupo" class="mt-1 block w-full" :value="old('grupo', $solicitante->grupo)" />
        <x-input-error :messages="$errors->get('grupo')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="telefono" value="Teléfono" />
        <x-text-input id="telefono" name="telefono" class="mt-1 block w-full" :value="old('telefono', $solicitante->telefono)" />
        <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Correo (para avisos de vencimiento)" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $solicitante->email)" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>
</div>

<div class="mt-6 flex items-center gap-4">
    <button class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Guardar</button>
    <a href="{{ route('solicitantes.index') }}" class="text-sm text-gray-600 hover:underline">Cancelar</a>
</div>