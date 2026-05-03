<div>
    <h1 class="text-2xl font-semibold mb-6 text-center">FORMULARIO PARA CREAR UNA NUEVA PREGUNTA</h1>
    @if (session()->has('message'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('message') }}</p>
        </div>
    @endif
    <div class="grid grid-cols-5 gap-4">
        {{-- PRIMERA COLUMNA --}}
        <div class="col-span-3">
            <div class="mb-4">
                {{-- {{ $questionText }} --}}
                <label class="block text-gray-700"><b>Enunciado de la pregunta </b> <span
                        class="text-green-600 text-2xl font-semibold">({{ $orden }})</span></label>
                {{-- <input type="text"  class="w-full p-2 border border-gray-300 rounded-full mt-1"> --}}
                <textarea wire:model="questionText" name="questionText" id="questionText" rows="4"
                    class="w-full p-2 border border-gray-300 rounded-md mt-1"></textarea>
                @error('questionText')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <div class="grid grid-cols-4 gap-4">
                <div>
                    <label class="block text-gray-700"><b>Seccion formulario</b></label>
                    <input type="number" wire:model="section"
                        class="w-full text-center p-2 border border-gray-300 rounded-full mt-1">
                    @error('section')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-span-3">
                    @if (in_array($questionType, ['select']))
                        <label class="block text-gray-700"><b>Lógica Condicional</b> (Opcional) >>>>>
                            {{ $newConditionalLogic['show_questions'] }}</label>
                        <div class="grid grid-cols-3 gap-2">
                            <input type="text" wire:model="newConditionalLogic.trigger_question"
                                placeholder="Pregunta desencadenante"
                                class="text-center text-sm font-medium p-2 border border-gray-300 rounded-full"
                                readonly>
                            <input type="text" wire:model="newConditionalLogic.trigger_option"
                                placeholder="Opción que la activa"
                                class="text-center text-sm font-medium p-2 border border-gray-300 rounded-full">
                            <input type="text" wire:model.live="newConditionalLogic.show_questions"
                                placeholder="Mostrar preguntas"
                                class="text-center text-sm font-medium p-2 border border-gray-300 rounded-full">
                            <button type="button" wire:click="addConditionalLogic"
                                class="bg-green-500 text-white px-4 py-2 rounded-full">Añadir Lógica</button>
                        </div>
                        @error('conditional_logic')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div>
                            @foreach ($conditional_logic as $index => $logic)
                                <div class="flex space-x-2 mt-2">
                                    Pregunta: {{ $logic['trigger_question'] }}, Opción: {{ $logic['trigger_option'] }},
                                    Mostrar:
                                    {{ is_array($logic['show_questions']) ? implode(',', $logic['show_questions']) : $logic['show_questions'] }}
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        {{-- SEGUNDA COLUMNA --}}
        <div class="col-span-2">
            <div class="mb-4">
                <label class="block text-gray-700"><b>Ancho de Pregunta</b></label>
                <select wire:model.live="display_width" class="w-full p-2 border border-gray-300 rounded-full mt-1">
                    <option value="">Seleccione el ancho</option>
                    <option value="full">Full</option>
                    <option value="half">Mitad</option>
                </select>
                @error('questionType')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-700"><b>Tipo de Pregunta</b></label>
                <select wire:model.live="questionType" class="w-full p-2 border border-gray-300 rounded-full mt-1">
                    <option value="">Seleccione el tipo de pregunta</option>
                    <option value="text">Text</option>
                    <option value="number">Number</option>
                    <option value="select">Select</option>
                    <option value="prioritized_choice">Prioritized Choice (Problematicas)</option>
                    <option value="service_evaluation">Service Evaluation (Evaluaciones)</option>
                    <option value="title_only">Titulo de pregunta para subpreguntas</option>
                </select>
                @error('questionType')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            @if (in_array($questionType, ['select', 'radio', 'checkbox', 'prioritized_choice']))
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Opciones:</label>
                    @foreach ($options as $index => $option)
                        <div class="flex items-center mb-2">
                            <input type="text" wire:model="options.{{ $index }}"
                                class="w-full p-2 border border-gray-300 rounded-full">
                            <button type="button" wire:click="removeOption({{ $index }})"
                                class="ml-2 bg-red-100 rounded-full p-2">
                                <svg class="w-4 h-4 fill-red-600" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 448 512">
                                    <path
                                        d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0L284.2 0c12.1 0 23.2 6.8 28.6 17.7L320 32l96 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 7.2-14.3zM32 128l384 0 0 320c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-320zm96 64c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224c0-8.8-7.2-16-16-16z" />
                                </svg>
                            </button>
                        </div>
                    @endforeach
                    <div class="flex justify-center">
                        <button type="button" wire:click="addOption"
                            class="bg-green-600 text-white rounded-full px-3 py-1 text-sm">Añadir Opcion</button>
                    </div>
                    @error('options')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            @endif
            @if (in_array($questionType, ['select', 'radio', 'checkbox', 'prioritized_choice', 'service_evaluation']))
                <div class="mt-6 flex justify-center">
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model.live="hasOtherOption" class="form-checkbox">
                        <span class="ml-2 text-sm font-medium">Incluye "Otra" opcion</span>
                    </label>
                </div>
            @endif
        </div>
    </div>

    <div class="flex justify-center">
        <button type="button" wire:click="back"
            class="bg-gray-500 text-white px-4 py-2 rounded-full text-sm font-medium mr-4">Volver</button>
        <button type="button" wire:click="submit"
            class="bg-blue-500 text-white px-4 py-2 rounded-full text-sm font-medium">Guardar Pregunta</button>
    </div>
</div>
