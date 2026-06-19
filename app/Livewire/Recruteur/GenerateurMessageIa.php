<?php

namespace App\Livewire\Recruteur;

use App\Models\Message;
use App\Models\Candidature;
use App\Services\GroqService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class GenerateurMessageIa extends Component
{
    public ?Candidature $candidature = null;
    public ?Message $messageGenere = null;
    public bool $generationEnCours = false;
    public bool $modeEdition = false;
    public string $contenuEdite = '';
    public bool $envoye = false;
    public string $typeMessage = '';

    // Date et heure d'entretien (uniquement pour la convocation)
    public string $dateEntretien = '';

    protected $listeners = ['candidatureSelectionnee'];

    public function candidatureSelectionnee($candidatureId)
    {
        $this->candidature = Candidature::with(['candidat', 'offre'])->find($candidatureId);
        $this->reset(['messageGenere', 'modeEdition', 'envoye', 'typeMessage']);
    }

    public function genererMessage(string $type)
    {
        if (!$this->candidature) {
            session()->flash('error_ia', 'Veuillez d\'abord sélectionner une candidature.');
            return;
        }

        $this->typeMessage = $type;
        $this->generationEnCours = true;

        // Reset date d'entretien si ce n'est pas une convocation
        if ($type !== 'convocation') {
            $this->dateEntretien = '';
        }

        try {
            $groq = app(GroqService::class);

            // Pour la convocation, on passe aussi la date/heure d'entretien
            if ($type === 'convocation' && !empty($this->dateEntretien)) {
                $this->messageGenere = $groq->genererMessage($type, $this->candidature, $this->dateEntretien);
            } else {
                $this->messageGenere = $groq->genererMessage($type, $this->candidature);
            }

            $this->contenuEdite = $this->messageGenere->contenu ?? '';
        } catch (\Exception $e) {
            session()->flash('error_ia', 'Erreur lors de la génération : ' . $e->getMessage());
        }

        $this->generationEnCours = false;
    }

    public function activerEdition()
    {
        $this->modeEdition = true;
    }

    public function sauvegarder()
    {
        $this->validate([
            'contenuEdite' => 'required|string|min:50',
        ]);

        if ($this->messageGenere) {
            $this->messageGenere->update([
                'contenu' => $this->contenuEdite,
                'statut_envoi' => 'valide',
                'valide_par' => Auth::id(),
            ]);


        }

        $this->modeEdition = false;
        session()->flash('success_ia', 'Message modifié et sauvegardé.');
    }

    public function envoyer()
    {
        if (!$this->messageGenere) {
            return;
        }

        $candidat = $this->messageGenere->candidature->candidat;
        $candidat->notify(new \App\Notifications\CandidatureNotification($this->messageGenere));

        $this->messageGenere->update([
            'statut_envoi' => 'envoye',
            'date_envoi' => now(),
            'valide_par' => Auth::id(),
        ]);

        $this->envoye = true;
        session()->flash('success_ia', '✅ Email envoyé avec succès au candidat !');
    }

    public function render()
    {
        return view('livewire.recruteur.generateur-message-ia');
    }
}

