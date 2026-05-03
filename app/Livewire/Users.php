<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination;
    
    public $search;

    public function render()
    {
        $users = User::whereDoesntHave('roles', function($query) {
            $query->where('name', 'Super Admin');
        })
        ->where(function($query) {
            $query->where('name', 'LIKE', '%' . $this->search . '%')
                  ->orWhere('email', 'LIKE', '%' . $this->search . '%');
        })
        ->with(['roles', 'team'])
        ->paginate(10);
        
        return view('livewire.users', compact('users'));
    }

    public function toggleStatus(User $user)
    {     
        try {
            $user->is_banned = !$user->is_banned;
            $user->save();
    
            $this->dispatch('alert', [
                'message' => $user->is_banned ? 'Usuario inhabilitado con éxito.' : 'Usuario habilitado con éxito.',
                'type' => 'success',
                'title' => 'Actualización exitosa'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'message' => 'Error al actualizar el estado del usuario' /* . $e->getMessage() */,
                'type' => 'error',
                'title' => 'Error'
            ]);
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
}
