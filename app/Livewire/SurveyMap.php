<?php

namespace App\Livewire;

use App\Models\Survey;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\On; 

class SurveyMap extends Component
{
    public $dateFrom;
    public $dateTo;
    public $markers = [];
    public $searchTerm = '';

    public function mount()
    {
        // Inicializar con el último mes por defecto
        $this->dateFrom = '' /* Carbon::now()->subMonth()->format('Y-m-d') */;
        $this->dateTo = ''/* Carbon::now()->format('Y-m-d') */;
        $this->loadMarkers();
    }

    #[On('refreshMap')] 
    public function loadMarkers()
    {
        $query = Survey::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        // Aplicar filtros de fecha si están establecidos
        /* if ($this->dateFrom && $this->dateTo) {
            $query->whereBetween('created_at', [
                Carbon::parse($this->dateFrom)->startOfDay(),
                Carbon::parse($this->dateTo)->endOfDay()
            ]);
        } */
        // Aplicar filtros de fecha al campo creation
        /* if ($this->dateFrom && $this->dateTo) {
            $fromDate = Carbon::parse($this->dateFrom)->startOfDay()->format('Y-m-d\TH:i:s\Z');
            $toDate = Carbon::parse($this->dateTo)->endOfDay()->format('Y-m-d\TH:i:s\Z');

            
            
            $query->where('creation', '>=', $fromDate)
                  ->where('creation', '<=', $toDate);
        } */
        if ($this->dateFrom && $this->dateTo) {
            $fromDate = Carbon::parse($this->dateFrom)->startOfDay()->format('Y-m-d');
            $toDate = Carbon::parse($this->dateTo)->endOfDay()->format('Y-m-d');
            
            $query->whereRaw("STR_TO_DATE(SUBSTRING(creation, 1, 10), '%Y-%m-%d') BETWEEN ? AND ?", 
                [$fromDate, $toDate]);
        }

        // Aplicar filtro de búsqueda si existe
        if ($this->searchTerm) {
            $query->where(function ($q) {
                $q->where('code', 'like', "%{$this->searchTerm}%")
                  ->orWhere('observation', 'like', "%{$this->searchTerm}%");
            });
        }

        $this->markers = $query->get()->map(function ($survey) {
            return [
                'id' => $survey->id,
                'lat' => (float) $survey->latitude,
                'lng' => (float) $survey->longitude,
                'title' => "Código: {$survey->code}",
                'info' => [
                    'user' => $survey->user->name,
                    'status' => $survey->status,
                    'observation' => $survey->observation,
                    'created_at' => $survey->creation->format('Y-m-d H:i'),
                ]
            ];
        })->toArray();

        $this->dispatch('markersUpdated', markers: $this->markers);
    }

    public function updatedDateFrom()
    {
        $this->loadMarkers();
    }

    public function updatedDateTo()
    {
        $this->loadMarkers();
    }

    public function updatedSearchTerm()
    {
        //dd('Buscando por: ' . $this->searchTerm);
        $this->loadMarkers();
    }
    
    public function render()
    {
        return view('livewire.survey-map');
    }
}
