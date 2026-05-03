<div>
    @if (session('notificacion'))
        <div class="alert alert-success" role="alert">
            <strong>Exito!</strong>{{ session('notificacion') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="max-w-7xl mx-auto p-4">
        <div class="card-header">
            <input wire:model.live="search"
                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50{{ $errors->has('name') ? ' border-red-500' : '' }}"
                placeholder="Buscar por el nombre o correo">
        </div>
        <div class="mt-4 table-responsive">
            <table class="w-full table-fixed">
                <thead>
                    <tr class="bg-gray-100">
                        <th
                            class="w-2 px-6 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-600 uppercase tracking-wider">
                            ID</th>
                        <th
                            class="px-6 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-600 uppercase tracking-wider">
                            Nombre</th>
                        <th
                            class="px-1 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-600 uppercase tracking-wider">
                            Correo</th>
                        <th
                            class="px-1 py-3 border-b-2 border-gray-300 text-center text-xs leading-4 font-medium text-gray-600 uppercase tracking-wider">
                            Rol(es)</th>
                        <th
                            class="px-1 py-3 border-b-2 border-gray-300 text-center text-xs leading-4 font-medium text-gray-600 uppercase tracking-wider">
                            Equipo</th>
                        <th
                            class="w-32 px-1 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-600 uppercase tracking-wider">
                            Status</th>
                        <th
                            class="w-20 px-1 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-600 uppercase tracking-wider">
                            Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="w-3 px-6 py-4 text-left border-b border-gray-300 text-sm leading-5 font-medium">
                                {{ $user->id }}</td>
                            <td
                                class="px-6 py-4 whitespace-no-wrap text-left border-b border-gray-300 text-sm leading-5 font-medium">
                                {{ $user->name }}</td>
                            <td
                                class="px-1 py-4 whitespace-no-wrap text-left border-b border-gray-300 text-sm leading-5 font-medium">
                                {{ $user->email }}</td>
                            <td
                                class="px-1 py-4 whitespace-no-wrap text-center border-b border-gray-300 text-sm leading-5 font-medium">
                                @foreach ($user->roles as $role)
                                    <span
                                        class="inline-block px-3 py-1 text-sm font-semibold text-blue-700 bg-blue-200 rounded-full">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="px-1 py-4 whitespace-no-wrap text-center border-b border-gray-300 text-sm leading-5 font-medium">
                                @isset($user->team->name)
                                    <span class="bg-sky-100 text-sky-600 rounded-full px-3 py-1.5 w-5 h-6">{{ $user->team->name ?? 'Sin equipo' }}</span>
                                @endisset
                            </td>
                            <td class="px-1 py-4 whitespace-no-wrap text-left border-b border-gray-300 text-sm leading-5 font-medium">
                                <div>
                                    @if ($user->is_banned)
                                    <span class="px-2  text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactivo</span>
                                    @else
                                        <span class="px-2  text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Activo</span>
                                    @endif
                                </div>
                                <label class="relative inline-flex cursor-pointer items-center mt-1">
                                    <input id="switch" type="checkbox" class="peer sr-only"
                                        id="switch-{{ $user->id }}" @if (!$user->is_banned) checked @endif
                                        wire:click="toggleStatus({{ $user }})" />
                                    <label for="switch" class="hidden"></label>
                                    <div
                                        class="peer h-6 w-11 rounded-full border bg-red-200 after:absolute after:left-[2px] after:top-0.5 after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-green-600 peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:ring-green-300">
                                    </div>
                                </label>
                            </td>
                            <td class="px-1 py-4 whitespace-no-wrap text-center border-b border-gray-300 text-sm leading-5 font-medium"
                                width="10px">
                                <a class="" href="{{ route('users.edit', $user) }}">
                                    <svg class="w-5 h-5 fill-green-500" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 512 512">
                                        <path
                                            d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160L0 416c0 53 43 96 96 96l256 0c53 0 96-43 96-96l0-96c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 96c0 17.7-14.3 32-32 32L96 448c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32l96 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L96 64z" />
                                    </svg>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No existe registro que coincida con el parametro de busqueda</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
        @if ($users->hasPages())
            <div class="mt-4">
                {{ $users->links() }}
            </div>
        @endif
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
