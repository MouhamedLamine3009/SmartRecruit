<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class GestionUtilisateurs extends Component
{
    use WithPagination;

    public string $recherche = '';
    public string $filtreRole = '';

    public ?int $confirmingDeleteId = null;
    public ?string $userNameToDelete = null;

    protected $queryString = ['recherche', 'filtreRole'];

    public function updatingRecherche(): void
    {
        $this->resetPage();
    }

    public function updatingFiltreRole(): void
    {
        $this->resetPage();
    }

    public function confirmDelete(int $userId): void
    {
        $this->confirmingDeleteId = $userId;

        $user = User::find($userId);
        $this->userNameToDelete = $user?->name;
    }

    public function cancelDelete(): void
    {
        $this->confirmingDeleteId = null;
        $this->userNameToDelete = null;
    }

    public function deleteUser(): void
    {
        if (!$this->confirmingDeleteId) {
            return;
        }

        $user = User::find($this->confirmingDeleteId);

        if ($user) {
            $user->delete();
        }

        $this->confirmingDeleteId = null;
        $this->userNameToDelete = null;

        session()->flash('success', 'Utilisateur supprimé avec succès.');
    }

    public function render()
    {
        $query = User::withCount('candidatures', 'offres')
            ->latest();

        if ($this->filtreRole) {
            $query->where('role', $this->filtreRole);
        }

        if ($this->recherche) {
            $search = $this->recherche;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $utilisateurs = $query->paginate(15);

        return view('livewire.admin.gestion-utilisateurs', compact('utilisateurs'));
    }
}

