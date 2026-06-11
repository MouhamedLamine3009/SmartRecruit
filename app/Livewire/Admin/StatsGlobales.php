<?php

namespace App\Livewire\Admin;

use App\Models\Candidature;
use App\Models\Message;
use App\Models\Offre;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class StatsGlobales extends Component
{
    public bool $chargement = true;
    public array $stats = [];

    public function mount()
    {
        $this->chargerStats();
    }

    public function chargerStats()
    {
        $this->chargement = true;
        $totalCandidatures = Candidature::count();

        $this->stats = [
            'total_candidatures'         => $totalCandidatures,
            'candidatures_cette_semaine' => Candidature::where('created_at', '>=', now()->startOfWeek())->count(),
            'candidatures_ce_mois'       => Candidature::where('created_at', '>=', now()->startOfMonth())->count(),
            'total_offres_publiees'      => Offre::where('statut', 'publiee')->count(),
            'total_offres'               => Offre::count(),
            'total_recruteurs'           => User::where('role', 'recruteur')->count(),
            'total_candidats'            => User::where('role', 'candidat')->count(),
            'messages_envoyes'           => Message::where('statut_envoi', 'envoye')->count(),
            'messages_generees'          => Message::where('statut_envoi', 'genere')->count(),
            'messages_validees'          => Message::where('statut_envoi', 'valide')->count(),

            'par_statut' => Candidature::selectRaw('statut, count(*) as total')
                                       ->groupBy('statut')
                                       ->pluck('total', 'statut')
                                       ->toArray(),

            'messages_par_type' => Message::selectRaw('type, count(*) as total')
                                          ->groupBy('type')
                                          ->pluck('total', 'type')
                                          ->toArray(),

            'delai_moyen_reponse' => DB::table('candidatures')
                ->join('messages', 'candidatures.id', '=', 'messages.candidature_id')
                ->where('messages.statut_envoi', 'envoye')
                ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, candidatures.created_at, messages.date_envoi)) as delai')
                ->value('delai') ?? 0,

            'taux_conversion' => $totalCandidatures > 0
                ? round((Candidature::where('statut', 'convoque')->count() / $totalCandidatures) * 100, 1)
                : 0,
        ];

        $this->chargement = false;
    }

    public function refreshStats()
    {
        $this->chargerStats();
    }

    public function render()
    {
        $logsSecurite = ActivityLog::with('user')
                                    ->latest()
                                    ->limit(6)
                                    ->get();

        $dernieresCandidatures = Candidature::with(['candidat', 'offre'])
                                            ->latest()
                                            ->limit(8)
                                            ->get();

        return view('livewire.admin.stats-globales', [
            'logsSecurite' => $logsSecurite,
            'dernieresCandidatures' => $dernieresCandidatures,
        ]);
    }
}
