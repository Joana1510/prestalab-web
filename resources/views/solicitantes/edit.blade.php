<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-blue-900">Editar solicitante {{ $solicitante->clave }}</h2>
    </x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('solicitantes.update', $solicitante) }}">
                    @csrf @method('PUT')
                    @include('solicitantes._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>