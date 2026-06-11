<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;

use App\Models\Message;
use App\Notifications\CandidatureNotification;
use Livewire\Component;

class MessageIa extends Component
{
    public Message $message;
    public string $contenuEdite = '';
    public bool $modificationMode = false;
    public bool $envoye = false;

    public function mount(Message $message)
    {
        $this->message = $message;
        $this->contenuEdite = $message->contenu;
    }

    /**
     * Activer le mode édition
     */
    public function activerEdition()
    {
        $this->modificationMode = true;
    }

    /**
     * Sauvegarder les modifications
     */
    public function sauvegarder()
    {
        $this->validate([
            'contenuEdite' => 'required|string|min:50',
        ]);

        $this->message->update([
            'contenu'      => $this->contenuEdite,
            'statut_envoi' => 'valide',
            'valide_par'   => Auth::id(),
        ]);

        $this->modificationMode = false;
        $this->dispatch('message-sauvegarde');
        session()->flash('message', 'Message sauvegardé !');
    }

    /**
     * Envoyer le message par email
     */
    public function envoyer()
    {
        // Récupérer le candidat
        $candidat = $this->message->candidature->candidat;

        // Envoyer la notification
        $candidat->notify(new CandidatureNotification($this->message));

        // Marquer comme envoyé
        $this->message->update([
            'statut_envoi' => 'envoye',
            'date_envoi'   => now(),
            'valide_par'   => Auth::id(),
        ]);

        $this->envoye = true;
        session()->flash('message', '✅ Email envoyé avec succès au candidat !');
    }

    public function render()
    {
        return view('livewire.message-ia');
    }
}