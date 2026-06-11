<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Candidature;
use App\Jobs\AnalyseCvJob;

class AnalysePendingCandidatures extends Command
{
    protected $signature = 'candidatures:analyse-pending {--batch=50} {--force : Force reanalysis of all candidatures}';
    protected $description = 'Analyse synchronously candidatures (by default only those without score). Use --force to reanalyse all.';

    public function handle()
    {
        $batch = (int) $this->option('batch');

        $force = (bool) $this->option('force');

        if ($force) {
            $this->info('Force enabled — recherche de toutes les candidatures...');
            $query = Candidature::query();
        } else {
            $this->info('Recherche des candidatures sans score...');
            $query = Candidature::whereNull('score');
        }
        $total = $query->count();

        if ($total === 0) {
            $this->info('Aucune candidature en attente.');
            return 0;
        }

        $this->info("Traitement de {$total} candidatures (batch={$batch})...");

        $query->chunk($batch, function ($candidatures) {
            foreach ($candidatures as $candidature) {
                $this->line("Analysing #{$candidature->id}...");
                AnalyseCvJob::dispatchSync($candidature);
            }
        });

        $this->info('Traitement termine.');
        return 0;
    }
}
