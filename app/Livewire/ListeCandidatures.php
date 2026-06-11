<?php

namespace App\Livewire;

use App\Models\Candidature;
use Livewire\Component;
use Livewire\WithPagination;

class ListeCandidatures extends Component
{
    use WithPagination;

    // Proprietes liees aux filtres
    public string $recherche = '';
    public string $filtreStatut = '';
    public string $filtreOffre = '';

    // Ecouter les changements et reinitialiser la pagination
    protected $queryString = ['recherche', 'filtreStatut', 'filtreOffre'];

    public function updatingRecherche()
    {
        $this->resetPage();
    }

    public function updatingFiltreStatut()
    {
        $this->resetPage();
    }

    public function updatingFiltreOffre()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Candidature::with(['candidat', 'offre'])
                            ->latest();

        // Appliquer les filtres
        if ($this->recherche) {
            $query->whereHas('candidat', function ($q) {
                $q->where('name', 'like', '%' . $this->recherche . '%')
                  ->orWhere('email', 'like', '%' . $this->recherche . '%');
            });
        }

        if ($this->filtreStatut) {
            $query->where('statut', $this->filtreStatut);
        }

        if ($this->filtreOffre) {
            $query->where('offre_id', $this->filtreOffre);
        }

        $candidatures = $query->paginate(15);

        $cvService = app(\App\Services\CvAnalysisService::class);
        foreach ($candidatures as $candidature) {
            if ($candidature->score === null && in_array($candidature->statut, ['recu', 'en_examen'])) {
                $cvService->remplirScoreManquant($candidature);
                $candidature->refresh();
            }
        }

        return view('livewire.liste-candidatures', compact('candidatures'));
    }
}

