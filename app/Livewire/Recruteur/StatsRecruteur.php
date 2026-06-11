<?php

namespace App\Livewire\Recruteur;

use App\Models\Candidature;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class StatsRecruteur extends Component
{
    public function render()
    {
        $offreIds = Auth::user()->offres()->pluck('id');

        // Base query: filter by offres of the current recruteur when present
        $base = Candidature::with('offre')
            ->when($offreIds->isNotEmpty(), fn($q) => $q->whereIn('offre_id', $offreIds));

        // Use PHP clone to safely duplicate the query builder for independent counts
        $totalCvAnalyses = (clone $base)->whereNotNull('score')->count();
        $totalCandidatures = (clone $base)->count();

        $tauxConversion = $totalCandidatures > 0
            ? round(((clone $base)->where('statut', 'convoque')->count() / $totalCandidatures) * 100, 1)
            : 0;

        $messagesIa = Message::whereHas('candidature', function ($q) use ($offreIds) {
            if ($offreIds->isNotEmpty()) {
                $q->whereIn('offre_id', $offreIds);
            }
        })->count();

        return view('livewire.recruteur.stats-recruteur', compact(
            'totalCvAnalyses',
            'totalCandidatures',
            'tauxConversion',
            'messagesIa'
        ));
    }
}

