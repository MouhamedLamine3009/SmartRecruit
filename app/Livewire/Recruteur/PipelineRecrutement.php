<?php

namespace App\Livewire\Recruteur;

use App\Models\Candidature;
use App\Models\Offre;
use Livewire\Component;
use Livewire\WithPagination;

class PipelineRecrutement extends Component
{
    use WithPagination;

    public string $recherche = '';
    public string $filtreStatut = '';
    public string $filtreOffre = '';
    public string $triScore = '';
    public string $triDate = '';

    protected $queryString = ['recherche', 'filtreStatut', 'filtreOffre', 'triScore', 'triDate'];

    public function updating($property)
    {
        if (in_array($property, ['recherche', 'filtreStatut', 'filtreOffre', 'triScore', 'triDate'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = Candidature::with(['candidat', 'offre', 'messages'])
            ->where('statut', '!=', 'annule')
            ->latest();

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

        if ($this->triScore === 'desc') {
            $query->orderBy('score', 'desc');
        } elseif ($this->triScore === 'asc') {
            $query->orderBy('score', 'asc');
        }

        if ($this->triDate === 'asc') {
            $query->oldest();
        } else {
            $query->latest();
        }

        $candidatures = $query->paginate(12);
        $offres = Offre::publiees()->get(['id', 'titre']);

        $cvService = app(\App\Services\CvAnalysisService::class);
        foreach ($candidatures as $candidature) {
            if ($candidature->score === null && in_array($candidature->statut, ['recu', 'en_examen'])) {
                $cvService->remplirScoreManquant($candidature);
                $candidature->refresh();
            }
        }

        return view('livewire.recruteur.pipeline-recrutement', compact('candidatures', 'offres'));
    }
}
