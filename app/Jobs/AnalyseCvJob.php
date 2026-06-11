<?php

namespace App\Jobs;

use App\Models\Candidature;
use App\Services\CvAnalysisService;
use App\Services\GroqService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Ce Job s'execute en arriere-plan (asynchrone)
 * Il analyse le CV et genere l'accuse de reception
 */
class AnalyseCvJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Nombre de tentatives en cas d'echec
    public int $tries = 3;

    public function __construct(
        private Candidature $candidature
    ) {}

    public function handle(CvAnalysisService $cvService, GroqService $groqService): void
    {
        try {
            // Anti-relance (idempotence): si l'analyse est déjà faite,
            // on ne relance jamais l'extraction/score.
            $candidatureFresh = $this->candidature->fresh();

            if ($candidatureFresh?->score !== null) {
                Log::info('AnalyseCvJob skipped (already analyzed)', [
                    'candidature_id' => $candidatureFresh->id,
                    'score' => $candidatureFresh->score,
                ]);

                return;
            }

            if ($candidatureFresh->statut === 'recu') {
                $candidatureFresh->update(['statut' => 'en_examen']);
            }

            Log::info('AnalyseCvJob started', [
                'candidature_id' => $candidatureFresh->id,
                'offre_id' => $candidatureFresh->offre_id,
                'user_id' => $candidatureFresh->user_id,
            ]);

            $result = $cvService->remplirScoreManquant($this->candidature);

            // 2. Generer et envoyer l'accuse de reception
            $message = $groqService->genererMessage('accuse_reception', $this->candidature);

            if ($message) {
                $candidat = $this->candidature->candidat;
                $candidat->notify(new \App\Notifications\CandidatureNotification($message));

                $message->update([
                    'statut_envoi' => 'envoye',
                    'date_envoi'   => now(),
                ]);
            }

            $score = $this->candidature->fresh()->score;

            Log::info('AnalyseCvJob finished', [
                'candidature_id' => $this->candidature->id,
                'score' => $score,
            ]);
        } catch (\Throwable $e) {
            Log::error('Erreur AnalyseCvJob: ' . $e->getMessage(), [
                'candidature_id' => $this->candidature->id,
                'exception' => (string) $e,
            ]);
        }
    }
}

