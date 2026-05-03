<x-app-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Crear Equipo</h1>
        <a href="{{ route('teams.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Volver</a>
    </div>
    <div class="mt-4">
        <form action="{{ route('teams.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Nombre de equipo:</label>
                <input type="text" name="name" id="name"
                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50{{ $errors->has('name') ? ' border-red-500' : '' }}"
                    placeholder="Escriba un nombre" value="{{ old('name') }}">
                @error('name')
                    <span class="text-sm text-red-500 mt-1">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="flex justify-center">
                <button type="submit"class="mt-2 px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:bg-indigo-700">Crear Equipo</button>
            </div>
        </form>
</x-app-layout>
