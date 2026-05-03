<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Survey;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class SurveyManager extends Component
{
    use WithPagination;
   
    public $selectedSurveyId;
    public $search;
    public $startDate;
    public $endDate;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        /* $surveys = Survey::with(['user'])
        ->where('code', 'LIKE', '%' . $this->search . '%')
        ->orWhereHas('user', function ($query) {
            $query->where('name', 'LIKE', '%' . $this->search . '%');
        });

        if ($this->startDate && $this->endDate) {
            $start = Carbon::createFromFormat('Y-m-d', $this->startDate)->startOfDay();
            $end = Carbon::createFromFormat('Y-m-d', $this->endDate)->endOfDay();

            $surveys = $surveys->whereBetween(DB::raw("STR_TO_DATE(creation, '%Y-%m-%dT%H:%i:%s.%fZ')"), [$start, $end]);
        } */
        $surveys = Survey::with(['user']) 
        ->where(function ($query) { 
            $query->where('code', 'LIKE', '%' . $this->search . '%') 
            ->orWhereHas('user', function ($query) { 
                $query->where('name', 'LIKE', '%' . $this->search . '%'); 
            }); 
        }); 
        if ($this->startDate && $this->endDate) { 
            $start = Carbon::createFromFormat('Y-m-d', $this->startDate)->startOfDay(); 
            $end = Carbon::createFromFormat('Y-m-d', $this->endDate)->endOfDay(); 
            $surveys = $surveys->whereBetween(DB::raw("STR_TO_DATE(ending, '%Y-%m-%dT%H:%i:%s.%fZ')"), [$start, $end]);
        }

        $surveys = $surveys->orderBy('id', 'desc')->paginate(10);

        return view('livewire.survey-manager', ['surveys' => $surveys]);
    }

    public function applyDateFilter()
    {
        $this->resetPage();
    }
}
