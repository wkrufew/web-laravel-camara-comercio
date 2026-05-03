<?php

namespace App\Livewire;

use App\Models\Question;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use phpDocumentor\Reflection\Types\This;

class FormQuestionsManager extends Component
{
    public $questionText = '';      // Texto de la pregunta
    public $questionType = '';  // Tipo de pregunta seleccionada      text
    public $section = '';          // Categoría de la pregunta
    public $options = [];           // Opciones para preguntas de selección múltiple o priorización
    public $hasOtherOption = false; // Indica si la opción "Otro" está presente
    public $orden;
    public $conditional_logic = [];           // Reglas de lógica condicional
    public $newConditionalLogic = [ 'trigger_question' => '', 'trigger_option' => '', 'show_questions' => [] ];

    public $display_width = ''; //ancho de la pregunta

    public function mount()
    {
        $this->resetFields();
        $this->orden = Question::count() + 1; // Cargar automáticamente el siguiente número de pregunta
        $this->newConditionalLogic['trigger_question'] = $this->orden;  // Pregunta actual
        $this->newConditionalLogic['show_questions'] = $this->orden + 1; // Siguiente pregunta por defecto

    }

    public function resetFields()
    {
        $this->questionText = '';
        $this->questionType = '';
        $this->options = [];
        $this->hasOtherOption = false;
        $this->section = '';
        $this->conditional_logic = [];
        $this->newConditionalLogic = [ 'trigger_question' => $this->orden, 'trigger_option' => '', 'show_questions' => $this->orden + 1 ];

        $this->display_width = '';
    }

    public function updatedQuestionType($value)
    {
        if($this->questionText == ''){
            $this->resetFields();
        }
    }

    public function addConditionalLogic()
    {
        $this->conditional_logic[] = $this->newConditionalLogic;
        $this->resetNewConditionalLogic();
    }

    public function resetNewConditionalLogic()
    {
        $this->newConditionalLogic = [ 'trigger_question' => $this->orden, 'trigger_option' => '', 'show_questions' => $this->orden + 1 ];
    }

    public function addOption()
    {
        if (in_array($this->questionType, ['select', 'prioritized_choice'])) {
            $this->options[] = '';
        }
    }

    public function removeOption($index)
    {
        unset($this->options[$index]);
        $this->options = array_values($this->options);
    }

    public function submit()
    {
        $this->validate($this->rules());

        Question::create([
            'question_text' => $this->questionText,
            'question_type' => $this->questionType,
            'options' => json_encode($this->options),
            'has_other_option' => $this->hasOtherOption,
            'section' => $this->section,
            'orden' => $this->orden,
            'conditional_logic' => !empty($this->conditional_logic) ? json_encode($this->conditional_logic) : null,
            'display_width' => $this->display_width,
        ]);

        $this->resetFields();
        $this->orden = Question::count() + 1;
        session()->flash('message', 'Question created successfully.');
        $this->newConditionalLogic['trigger_question'] = $this->orden;
        $this->newConditionalLogic['show_questions'] = $this->orden + 1;
    }

    public function rules()
    {
        $rules = [
            'questionText' => 'required|string|max:255',
            'section' => 'required|numeric',
            'questionType' => 'required',
            'display_width' => 'required',
        ];

        if (in_array($this->questionType, ['select', 'prioritized_choice'])) {
            $rules['options'] = 'required|array|min:1';
            $rules['options.*'] = 'required|string';
            $rules['conditional_logic'] = 'nullable|array';
        }

        return $rules;
    }

    //funcion para volver al listado
    public function back()
    {
        return redirect()->route('questions.index');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.form-questions-manager');
    }
}
