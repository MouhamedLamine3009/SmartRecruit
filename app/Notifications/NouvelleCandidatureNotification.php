<?php

namespace App\Notifications;

use App\Models\Candidature;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NouvelleCandidatureNotification extends Notification
{
    use Queueable;

    public function __construct(
        private Candidature $candidature,
        private string $contenu
    ) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $lignes = preg_split('/\r?\n/', $this->contenu);
        $sujet = 'Nouvelle candidature';
        $corps = $this->contenu;

        foreach ($lignes as $index => $ligne) {
            if (str_starts_with(strtolower(trim($ligne)), 'objet')) {
                $sujet = trim(str_ireplace(['objet :', 'objet:'], '', $ligne));
                $corps = trim(implode("\n", array_slice($lignes, $index + 1)));
                break;
            }
        }

        $mail = (new MailMessage)
            ->subject($sujet)
            ->greeting("Bonjour {$notifiable->name},")
            ->line($corps)
            ->action('Voir la candidature', url(route('recruteur.candidatures.show', $this->candidature)))
            ->salutation('Cordialement,')
            ->line('L\'équipe SmartRecruit');

        return $mail;
    }
}
