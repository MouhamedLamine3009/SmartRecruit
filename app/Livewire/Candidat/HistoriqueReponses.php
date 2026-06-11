<?php

namespace App\Livewire\Candidat;

use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class HistoriqueReponses extends Component
{
    public function render()
    {
        $messages = Message::whereHas('candidature', function ($q) {
            $q->where('user_id', Auth::id());
        })
        ->where('statut_envoi', 'envoye')
        ->with(['candidature.offre'])
        ->latest()
        ->limit(10)
        ->get();

        return view('livewire.candidat.historique-reponses', compact('messages'));
    }
}

