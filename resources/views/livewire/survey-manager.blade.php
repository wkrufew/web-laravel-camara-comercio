<div>
    <div>
        <!-- Mostrar encuestas completadas -->
        {{-- <h2 class="py-4 text-center font-semibold">Encuestas Completadas Sincronizadas</h2> --}}
        <div class="text-right mb-4 flex space-x-2 mt-4">
            <input wire:model.live.debounce.500ms="search"
                class="flex-1 mt-1 block w-full rounded-full shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50{{ $errors->has('name') ? ' border-red-500' : '' }}"
                placeholder="Buscar por codigo de formulario o nombre del usuario">
            <!-- Campos de rango de fechas y botón para aplicar filtro -->
            <div
                class="flex items-center space-x-4 border bg-sky-600 border-dashed border-green-700 rounded-full px-2 py-1">
                <div>
                    {{-- <label for="startDate">Inicio</label> --}}
                    <input type="date" id="startDate" wire:model="startDate" class="rounded-full">
                </div>
                <div>
                    {{-- <label for="endDate">Fin</label> --}}
                    <input type="date" id="endDate" wire:model="endDate" class="rounded-full">
                </div>
                <button wire:click="applyDateFilter"
                    class="px-4 py-1 bg-sky-700 border border-sky-800 text-white rounded-full hover:bg-sky-600">Filtrar</button>
            </div>
        </div>
        <!-- component -->
        <div class="flex flex-col">
            <div class="overflow-x-auto sm:mx-0.5 lg:mx-0.5">
                <div class="py-2 inline-block min-w-full ">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-200 border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-left">
                                        ID
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-left">
                                        Usuario
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-left">
                                        Codigo E.
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-left">
                                        Ubicación
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-left">
                                        Apertura/Cierre
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-left">
                                        Estado E
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-left">
                                        Fecha Sync.
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-left">
                                        Opciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($surveys as $survey)
                                    <tr class="bg-white border-b transition duration-300 ease-in-out hover:bg-gray-100">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $survey->id }}
                                        </td>
                                        <td class="text-sm text-gray-900 px-6 py-4 whitespace-nowrap">
                                            {{ $survey->user->name ?? '' }} {{-- {{ $survey->responses->first()->user->name ?? 'Anónimo' }} --}}
                                        </td>
                                        <td class="text-sm text-gray-900 px-6 py-4 whitespace-nowrap">
                                            {{ $survey->code }}
                                        </td>
                                        <td class="text-sm text-gray-900 px-6 py-4 whitespace-nowrap">
                                            <span class="font-semibold">Lat.: </span> {{ $survey->latitude }} <br> <span
                                                class="font-semibold">Long.: </span>{{ $survey->longitude }}
                                        </td>
                                        <td class="text-sm text-gray-900 px-6 py-4 whitespace-nowrap">
                                            <span class="font-semibold">Aper.: </span>{{ $survey->creation }} <br>
                                            <span class="font-semibold">Cier.: </span> {{ $survey->ending }}
                                        </td>
                                        <td class="text-center px-6 py-4 whitespace-nowrap">
                                            @if ($survey->status == 'rechazo')
                                                <span
                                                    class="text-red-800 bg-red-200 rounded-full px-2 py-1 text-sm font-semibold">Rechazado</span>
                                            @elseif ($survey->status == 'completo')
                                                <span
                                                    class="text-green-800 bg-green-200 rounded-full px-2 py-1 text-sm font-semibold">Completo</span>
                                            @elseif ($survey->status == 'incompleto')
                                                <span
                                                    class="text-gray-800 bg-gray-200 rounded-full px-2 py-1 text-sm font-semibold">Incompleto</span>
                                            @else
                                            @endif
                                        </td>
                                        <td class="text-sm text-gray-900 px-6 py-4 whitespace-nowrap">
                                            {{ $survey->created_at }} {{-- <br>
                                            {{ $survey->synced_at }} --}}
                                        </td>
                                        <td class="text-center">
                                            <a title="Ver detalles de encuesta y respuestas"
                                                href="{{ route('forms.show', $survey) }}"
                                                class="p-2 rounded-full bg-sky-700 hover:bg-sky-800 inline-block">
                                                <svg class="size-4 fill-white" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 576 512">
                                                    <path
                                                        d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z" />
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginación -->
                    <div class="mt-4">
                        {{ $surveys->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
