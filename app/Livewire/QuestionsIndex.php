<?php

namespace App\Livewire;

use App\Models\Question;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class QuestionsIndex extends Component
{
    use WithPagination;

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $questions = Question::where('question_text', 'LIKE', '%' . $this->search . '%')
                        ->paginate(20);
        
                        return view('livewire.questions-index', [
            'questions' => $questions,
        ]);
    }
}
