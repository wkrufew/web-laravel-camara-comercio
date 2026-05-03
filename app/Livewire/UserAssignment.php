<?php

namespace App\Livewire;

use App\Models\Team;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

class UserAssignment extends Component
{
    public $team;
    public $users;
    public $asignaciones;
    public $selectedUserId;
    public $editingCertificateId;
    public $editingAssignedAt;

    //assignUser selectedUserId availableUsers

    public function mount(Team $team)
    {
        $this->team = $team;
        $this->loadUsers();
    }

    public function loadUsers()
    {
        $this->users = $this->team->users/* ->orderBy('name', 'desc')->get() */;
    }

    public function assignUser()
    {
        $this->validate([
            'selectedUserId' => 'required|exists:users,id'
        ], [
            'selectedUserId.required' => 'Por favor seleccione un usuario.',
            'selectedUserId.exists' => 'El usuario no existe.'
        ]);

        try {

            $user = User::findOrFail($this->selectedUserId);

            $user->team_id = $this->team->id;
            $user->save();

            $this->reset('selectedUserId');

            $this->loadUsers();

            $this->dispatch('alert', [
                'message' => 'Usuario asignado con éxito.',
                'type' => 'success',
                'title' => 'Actualización exitosa'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'message' => 'Error al asignar el usuario' . $e->getMessage(),
                'type' => 'error',
                'title' => 'Error'
            ]);
        }
    }

    public function removeUser(User $user)
    {
        try {
            $user->team_id = null;
            $user->save();

            $this->loadUsers();

            $this->dispatch('alert', [
                'message' => 'Usuario eliminado del equipo con éxito.',
                'type' => 'success',
                'title' => 'Actualización exitosa'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'message' => 'Error al eliminar al usuario del equipo' . $e->getMessage(),
                'type' => 'error',
                'title' => 'Error'
            ]);
        }
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $assignedUser = $this->users;

        $hasSupervisor = $assignedUser->contains(function ($user) {
            return $user->roles->contains('name', 'Supervisor');
        });

        $availableUsersQuery = User::where('is_banned', false)
            ->whereNull('team_id')
            ->whereHas('roles', function ($query) use ($hasSupervisor) {
                if ($hasSupervisor) {
                    $query->whereNotIn('name', ['Supervisor', 'Super Admin']);
                } else {
                    $query->whereIn('name', ['Supervisor', 'Encuestador']);
                }
            })
            ->whereNotIn('id', $assignedUser->pluck('id'));

        $availableUsers = $availableUsersQuery->get();

        return view('livewire.user-assignment', compact('availableUsers'));
    }
}
