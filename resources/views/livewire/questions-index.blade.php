<div>
    <div>
        <h1 class="text-center font-bold text-lg mb-4">
            LISTADO DE PREGUNTAS
        </h1>
    </div>
    <div>
        <!-- Mostrar preguntas creadas -->
        <div class="text-right mb-4 flex space-x-2">
            <input wire:model.live="search"
                class="flex-1 mt-1 block w-full rounded-full shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50{{ $errors->has('name') ? ' border-red-500' : '' }}"
                placeholder="Buscar por nombre de la pregunta">
            <a class="px-3 py-1 bg-blue-600 text-white rounded-full flex items-center text-sm font-medium"
                href="{{ route('form-questions') }}">
                Crear Pregunta
            </a>
        </div>
        <!-- component -->
        <div class="flex flex-col">
            <div class="overflow-x-auto sm:mx-0.5 lg:mx-0.5">
                <div class="py-2 inline-block min-w-full ">
                    <div class="overflow-hidden">
                        <table class="min-w-full">
                            <thead class="bg-gray-200 border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 py-3 text-center">
                                        Orden
                                    </th>
                                    <th scope="col"
                                        class="text-sm font-medium text-gray-900 py-3 text-center bg-green-300">
                                        Seccion
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-3 py-3 text-left">
                                        Enunciado de la Pregunta
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-3 py-3 text-left">
                                        Tipo de Pregunta
                                    </th>
                                    <th scope="col"
                                        class="text-sm font-medium text-gray-900 px-3 py-3 text-left bg-blue-300">
                                        Opciones de la pregunta
                                    </th>
                                    <th scope="col"
                                        class="text-sm font-medium text-gray-900 px-0 py-3 text-center bg-cyan-300">
                                        Reglas
                                    </th>
                                    <th scope="col"
                                        class="text-sm font-medium text-gray-900 px-0 py-3 text-center bg-indigo-300">
                                        Otro Cual
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 py-3 text-center">
                                        {{-- Opciones --}}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($questions as $question)
                                    <tr
                                        class="bg-white border-b border-gray-300 transition duration-300 ease-in-out hover:bg-gray-100">
                                        <td
                                            class="px-1 py-3 text-center whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $question->orden }}
                                        </td>
                                        <td class="px-1 py-3 text-center text-sm font-medium text-gray-900 bg-green-50">
                                            {{ $question->section }}
                                        </td>
                                        <td class="w-80 text-xs text-gray-900 font-light px-3 py-3">
                                            {{ $question->question_text }}
                                        </td>
                                        <td class="text-xs text-gray-900 font-light px-3 py-3 whitespace-nowrap">
                                            {{ $question->question_type }}
                                        </td>
                                        <td class="w-64 text-xs text-gray-900 px-1 py-1 bg-sky-100">
                                            @if ($question->question_type == 'title_only')
                                                <b>Titulo de seccion</b>
                                            @elseif ($question->options)
                                                <ul class="list-disc pl-3.5">
                                                    @foreach (json_decode($question->options) as $option)
                                                        <li class=""><span
                                                                class="line-clamp-1">{{ $option }}</span></li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </td>
                                        <td class="w-44 text-xs text-gray-900 px-1 py-1 bg-cyan-100">
                                            @if ($question->conditional_logic)
                                                @foreach (json_decode($question->conditional_logic, true) as $logic)
                                                    @if ($logic['trigger_option'] != null)
                                                        {{ $logic['trigger_option'] }} -
                                                    @endif
                                                    Bloquea a {{ $logic['show_questions'] }}<br>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td
                                            class="text-sm text-gray-900 font-light py-3 whitespace-nowrap text-center bg-indigo-50">
                                            @if ($question->has_other_option)
                                                <span
                                                    class="bg-blue-200 text-blue-600 rounded-full px-3 py-2 w-3 h-3 font-semibold">{{ $question->has_other_option }}</span>
                                            @endif
                                        </td>
                                        <td
                                            class="text-sm text-gray-900 font-light px-1 py-3 whitespace-nowrap text-center">
                                            <button wire:confirm="Esta seguro de eliminar esta pregunta?"
                                                class="bg-red-600 text-white p-2 rounded-full"
                                                wire:click="destroy({{ $question }})">
                                                <svg class="w-4 h-4 fill-white" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 448 512">
                                                    <path
                                                        d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0L284.2 0c12.1 0 23.2 6.8 28.6 17.7L320 32l96 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 7.2-14.3zM32 128l384 0 0 320c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-320zm96 64c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16z" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginación -->
                    @if ($questions->hasPages())
                        <div class="mt-4">
                            {{ $questions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
