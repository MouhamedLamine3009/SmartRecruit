<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CandidatureNotification extends Notification
{
    use Queueable;

    public function __construct(
        private Message $message
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        // Extraire le sujet du message genere par l'IA
        $lignes = explode("\n", $this->message->contenu);
        $sujet  = 'Information concernant votre candidature';
        $corps  = $this->message->contenu;

        // Si l'IA a inclus un "Objet :", on l'utilise comme sujet
        foreach ($lignes as $index => $ligne) {
            if (str_starts_with(strtolower(trim($ligne)), 'objet')) {
                $sujet = trim(str_ireplace(['objet :', 'objet:'], '', $ligne));
                $corps = implode("\n", array_slice($lignes, $index + 1));
                break;
            }
        }

        return (new MailMessage)
            ->subject($sujet)
            ->greeting("Bonjour {$notifiable->name},")
            ->line($corps)
            ->salutation('Cordialement,')
            ->line('L\'equipe des Ressources Humaines');
    }

    public function toArray($notifiable): array
    {
        return [
            'type'            => $this->message->type,
            'candidature_id'  => $this->message->candidature_id,
            'message_id'      => $this->message->id,
        ];
    }
}

