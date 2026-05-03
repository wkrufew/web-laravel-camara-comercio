<div>
    <div class="bg-gray-100 p-2 md:p-4 rounded-md">
        <h2 class="text-lg font-semibold text-center uppercase mb-2">Información del Equipo</h2>
        <div class=" flex justify-center text-sm">
            <div class="grid grid-cols-2 md:grid-cols-2 gap-2 md:gap-4">
                <p class="col-span-2 md:col-span-1"><strong>Equipo:</strong> {{ $team->name }}</p>
                <p class="col-span-2 md:col-span-1"><strong>Estado:</strong> 
                    @if ($team->is_active)
                        <span class="px-2  text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Activo</span>
                    @else
                        <span class="px-2  text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactivo</span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="bg-gray-100 p-4 my-4 rounded-md">
        <h3 class="text-lg font-semibold mb-2 uppercase text-center">ASIGNACION DE USUARIOS</h3>
        @if ($users->count() <= 3)    
            <div class="flex justify-center items-center space-x-2">
                <form wire:submit.prevent="assignUser" class="mt-2">
                    <select wire:model="selectedUserId" class="text-sm w-48 border border-gray-400  p-2 rounded-full {{ $errors->has('selectedUserId') ? ' border-red-500' : '' }}">
                        <option value="">Seleccione un usuario</option>
                        @foreach($availableUsers as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->roles->first()->name ?? 'Sin Rol' }} {{-- {{ $user->roles->pluck('name')->implode(', ') }} --}}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-green-600 text-sm text-white px-4 py-2 rounded-full ml-2">Asignar</button>
                </form>
            </div>
        @else
            <div class="rounded-md bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mt-5" role="alert">
                <p>El equipo puede estar conformado unicamente por 4 integrantes</p>
            </div>
        @endif
       <div class="flex justify-center">
            @error('selectedUserId')
                <span class="error text-red-600 py-2 text-sm ml-2">{{ $message }}</span>
            @enderror
       </div>
    </div>

    <div class="bg-gray-100 p-4 rounded-md">
        <h3 class="text-lg font-semibold mb-2 text-center uppercase">Listado usuarios del equipo</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white overflow-hidden rounded-md">
                <thead>
                    <tr class="text-sm text-left">
                        <th class="py-2 px-4 border-b">No.</th>
                        <th class="py-2 px-4 border-b">Nombre</th>
                        <th class="py-2 px-4 border-b">Telefono</th>
                        <th class="py-2 px-4 border-b">Correo</th>
                        <th class="py-2 px-4 border-b text-center">Rol</th>
                        <th class="py-2 px-4 border-b text-center">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $index => $user)
                        <tr class="text-sm">
                            <td class="py-1 px-2 border-b">{{ $user->id }}</td>
                            <td class="py-1 px-2 border-b">{{ $user->name }}</td>
                            <td class="py-1 px-2 border-b">{{ $user->phone }}</td>
                            <td class="py-1 px-2 border-b">{{ $user->email }}</td>
                            <td class="py-0.5 px-1 border-b text-center">
                                <span class="rounded-full px-2 py-1 bg-blue-500 text-blue-100 text-center font-medium">{{ $user->roles->first()->name ?? 'Sin Rol' }}</span>
                            </td>
                            <td class="py-1 px-2 border-b text-center">
                                @if ($team->is_banned)
                                    <span class="px-2  text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactivo</span>
                                @else
                                    <span class="px-2  text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Activo</span>
                                @endif
                            </td>
                            <td class="py-1 px-2 border-b text-center">
                                <button wire:click="removeUser({{ $user->id }})" wire:confirm="Esta seguro de eliminar al usuario?" class="bg-red-500 text-white p-2 ml-1 rounded-full">
                                    <svg class="w-4 h-4 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0L284.2 0c12.1 0 23.2 6.8 28.6 17.7L320 32l96 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 7.2-14.3zM32 128l384 0 0 320c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-320zm96 64c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16z"/></svg>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @push('js')
        <script>
            document.addEventListener('livewire:init', () => {
                Livewire.on('alert', (eventData) => {

                    const data = eventData[0];

                    const Toast = Swal.mixin({
                        toast: true,
                        position: "top-end",
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.onmouseenter = Swal.stopTimer;
                            toast.onmouseleave = Swal.resumeTimer;
                        }
                    });
                    Toast.fire({
                        icon: data.type,
                        title: data.message,
                    });
                });
            });
        </script>
    @endpush
</div>
