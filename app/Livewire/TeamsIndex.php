<?php

namespace App\Livewire;

use App\Models\Team;
use Livewire\Component;
use Livewire\WithPagination;

class TeamsIndex extends Component
{
    use WithPagination;

    public $search;


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function toggleStatus(Team $team)
    {
        try {
            $team->is_active = !$team->is_active;
            $team->save();

            $this->dispatch('alert', [
                'message' => $team->is_active ? 'Equipo habilitado con éxito.' : 'Equipo inhabilitado con éxito.',
                'type' => 'success',
                'title' => 'Actualización exitosa'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'message' => 'Error al actualizar el estado del Equipo' /* . $e->getMessage() */,
                'type' => 'error',
                'title' => 'Error'
            ]);
        }
    }

    public function render()
    {

        $teams = Team::withCount('users') // Agregamos el conteo de usuarios directamente en la consulta
                        ->where('name', 'LIKE', '%' . $this->search . '%')
                        ->paginate(10);
        return view('livewire.teams-index', compact('teams'));
    }
}
