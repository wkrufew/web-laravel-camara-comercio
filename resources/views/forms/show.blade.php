<x-app-layout>
    <div class="w-full flex items-center justify-center bg-black rounded-lg md:rounded-full px-3 py-2">
        <h2 class="text-lg font-bold text-white text-center">DETALLES DE LA ENCUESTA <span
                class="uppercase text-sky-600">{{ $survey->code }}</span> REALIZADA POR
            <span class="uppercase text-sky-600">{{ $survey->user->name }} </span>
        </h2>
    </div>

    <div>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-4 border border-gray-200 rounded-lg p-3">
            <div class="bg-gray-100 p-3 rounded-lg">
                <h3 class="text-sm font-bold uppercase">Usuario</h3>
                <hr class="my-2">
                <div class="text-sm">
                    <p><span class="font-semibold">Cedula: </span>{{ $survey->user->document }}</p>
                    <p><span class="font-semibold">Tablet: </span>{{ $survey->user->tablet }}</p>
                </div>
            </div>
            <div class="bg-gray-100 p-3 rounded-lg">
                <h3 class="text-sm font-bold uppercase">Ubicación</h3>
                <hr class="my-2">
                <div class="text-sm">
                    <p><span class="font-semibold">Latitud: </span>{{ $survey->latitude }}</p>
                    <p><span class="font-semibold">Longitud: </span>{{ $survey->longitude }}</p>
                </div>
            </div>
            <div class="bg-gray-100 p-3 rounded-lg">
                <h3 class="text-sm font-bold uppercase">Apertura y Cierre</h3>
                <hr class="my-2">
                <div class="text-sm">
                    <p><span class="font-semibold">Abierto: </span>{{ $survey->creation }}</p>
                    <p><span class="font-semibold">Cerrado: </span>{{ $survey->ending }}</p>
                </div>
            </div>
            <div class="bg-gray-100 p-3 rounded-lg">
                <h3 class="text-sm font-bold uppercase">Observacion</h3>
                <hr class="my-2">
                <div class="text-sm">
                    <p>{{ $survey->observation }}</p>
                </div>
            </div>

        </div>

    </div>
    <hr class="my-4">
    <div
        class="flex items-center justify-center {{ $survey->status == 'completo' ? 'bg-green-700' : 'bg-red-700' }}  rounded-full px-3 py-2">
        <h2 class="text-lg font-bold text-white text-center">PREGUNTAS Y RESPUESTAS DE FORMULARIO
            (@if ($survey->status == 'rechazo')
                RECHAZADO
            @elseif ($survey->status == 'completo')
                COMPLETO
            @endif)
        </h2>
    </div>

    <div class="mt-2 border border-gray-200 rounded-lg shadow-md p-4">
        <div class="space-y-3">
            @php
                $acumP = 0;
                $acumC = 0;
            @endphp
            @foreach ($survey->responses as $respuesta)
                @if ($respuesta->question->question_type == 'prioritized_choice')
                    @php
                        $acumP = $acumP + 1;
                    @endphp
                    @if ($acumP == 1)
                        <div class="py-1 px-3 bg-sky-700 text-white text-center mb-2 rounded-lg">
                            PREGUNTAS DE PRIORIZACION DE PROBLEMATICAS
                        </div>
                    @endif
                @endif
                @if ($respuesta->question->question_type == 'service_evaluation')
                    @php
                        $acumC = $acumC + 1;
                    @endphp
                    @if ($acumC == 1)
                        <div class="py-1 px-3 bg-indigo-700 text-white text-center mb-2 rounded-lg">
                            PREGUNTAS DE EVALUACION DE SERVICIOS
                        </div>
                    @endif
                @endif
                <div class="rounded-lg mb-2 bg-gray-100 overflow-hidden border border-gray-200 shadow-md">
                    <div class="flex space-x-2 px-3 font-semibold text-sm py-2">
                        <div>
                            @if ($respuesta->question->indice)
                                {{ $respuesta->question->indice }}.
                            @elseif($respuesta->option_index)
                                {{ $respuesta->option_index }}.
                            @endif
                        </div>
                        @if ($respuesta->question->indice)
                            <h4 class="">{{ $respuesta->question->question_text }} </h4>
                        @else
                            <span class="mr-1">{{ $respuesta->answer_text ? $respuesta->answer_text : '-' }}</span>

                            {{-- <p
                                class="bg-white px-3 py-2 text-sm border-l-4 border-green-600 rounded-lg border-r border-t border-b">
                                {{ $respuesta->option_index }}.
                                {{ $respuesta->answer_text ? $respuesta->answer_text : '-' }}
                            </p> --}}
                        @endif
                    </div>
                    @if (
                        $respuesta->question->question_type != 'prioritized_choice' &&
                            $respuesta->question->question_type != 'service_evaluation')
                        <p
                            class="bg-white px-3 py-2 text-sm border-l-4 border-green-600 rounded-lg border-r border-t border-b">
                            {{ $respuesta->answer_text ? $respuesta->answer_text : '-' }}
                        </p>
                    @endif

                    @if ($respuesta->question->question_type == 'prioritized_choice')
                        <div
                            class="bg-sky-50 p-2 text-xs space-y-1 border-l-4 border-r border-t border-b border-sky-700 rounded-lg {{ $respuesta->question->question_type == 'prioritized_choice' ? 'mt-0' : 'mt-2' }}">
                            <p class="">
                                <b>Prioridad: </b> {{ $respuesta->priority }}
                            </p>
                            <p class="">
                                <b>Sugerencia: </b>{{ $respuesta->suggestion }}
                            </p>
                        </div>
                    @elseif($respuesta->question->question_type == 'service_evaluation')
                        <div
                            class="bg-indigo-50 p-2 text-xs space-y-1 border-l-4 border-r border-t border-b border-indigo-700 rounded-lg {{ $respuesta->question->question_type == 'service_evaluation' ? 'mt-0' : 'mt-2' }}">
                            <p class="">
                                <b>Calificacion: </b> {{ $respuesta->calification }}
                            </p>
                            @if ($respuesta->calification < 4)
                                <p class="">
                                    <b>Observacion: </b>{{ $respuesta->observation }}
                                </p>
                                <p class="">
                                    <b>Sugerencia: </b>{{ $respuesta->improvement_suggestion }}
                                </p>
                                <p class="">
                                    <b>Frecuencia: </b>{{ $respuesta->improvement_frequency }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>



</x-app-layout>
