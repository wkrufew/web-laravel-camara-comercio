<x-app-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Listo de Equipos</h1>
        <a href="{{ route('teams.create') }}"
            class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Crear Equipo</a>
    </div>
    
    @if (session('message'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mt-5" role="alert">
            <p>{{ session('message') }}</p>
        </div>
    @endif

    <div>
        @livewire('teams-index')
    </div>

</x-app-layout>