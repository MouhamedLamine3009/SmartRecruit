<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Notifications\CandidatureNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Afficher un message IA
     */
    public function show(Message $message)
    {
        $message->load(['candidature.candidat', 'candidature.offre', 'validateur']);
        return view('recruteur.messages.show', compact('message'));
    }

    /**
     * Valider un message (sans l'envoyer)
     */
    public function valider(Request $request, Message $message)
    {
        $message->update([
            'statut_envoi' => 'valide',
            'valide_par'   => Auth::id(),
        ]);

        return back()->with('success', 'Message valide ! Vous pouvez maintenant l\'envoyer.');
    }

    /**
     * Envoyer le message par email au candidat
     */
    public function envoyer(Request $request, Message $message)
    {
        $candidat = $message->candidature->candidat;

        // Envoyer la notification
        $candidat->notify(new CandidatureNotification($message));

        // Marquer comme envoye
        $message->update([
            'statut_envoi' => 'envoye',
            'date_envoi'   => now(),
            'valide_par'   => Auth::id(),
        ]);

        return back()->with('success', 'Email envoyé avec succes au candidat !');
    }

    /**
     * Mettre a jour le contenu d'un message
     */
    public function update(Request $request, Message $message)
    {
        $validated = $request->validate([
            'contenu' => 'required|string|min:50',
        ]);

        $message->update([
            'contenu'      => $validated['contenu'],
            'statut_envoi' => 'valide',
            'valide_par'   => Auth::id(),
        ]);

        return back()->with('success', 'Message mis a jour et valide !');
    }
}

