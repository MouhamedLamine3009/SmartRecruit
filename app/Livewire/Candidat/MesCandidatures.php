<?php

namespace App\Livewire\Candidat;

use App\Models\Candidature;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MesCandidatures extends Component
{
    public function render()
    {
        $candidatures = Candidature::where('user_id', Auth::id())
                                   ->with(['offre.recruteur.entreprise', 'offre', 'messages'])
                                   ->where('statut', '!=', 'annule')
                                   ->latest()
                                   ->get();

        $cvService = app(\App\Services\CvAnalysisService::class);
        foreach ($candidatures as $candidature) {
            if ($candidature->score === null && in_array($candidature->statut, ['recu', 'en_examen'])) {
                $cvService->remplirScoreManquant($candidature);
                $candidature->refresh();
            }
        }

        // Timeline data pour chaque candidature
        $timelineData = [];
        foreach ($candidatures as $c) {
            $timelineData[$c->id] = $this->buildTimeline($c);
        }

        return view('livewire.candidat.mes-candidatures', compact('candidatures', 'timelineData'));
    }

    private function buildTimeline(Candidature $candidature): array
    {
        $steps = [
            ['statut' => 'recu', 'label' => 'Dossier recu', 'icon' => 'inbox'],
            ['statut' => 'en_examen', 'label' => 'En cours d\'examen', 'icon' => 'search'],
            ['statut' => 'preselectionne', 'label' => 'Preselectionne', 'icon' => 'star'],
            ['statut' => 'convoque', 'label' => 'Convoque', 'icon' => 'calendar'],
        ];

        $currentIndex = array_search($candidature->statut, array_column($steps, 'statut'));
        if ($currentIndex === false && $candidature->statut === 'refuse') {
            return [
                ...array_slice($steps, 0, 2),
                ['statut' => 'refuse', 'label' => 'Refuse', 'icon' => 'x-circle']
            ];
        }
        if ($currentIndex === false && $candidature->statut === 'archive') {
            return [
                ...array_slice($steps, 0, 2),
                ['statut' => 'archive', 'label' => 'Archive', 'icon' => 'archive']
            ];
        }

        return array_slice($steps, 0, $currentIndex + 1);
    }
}
