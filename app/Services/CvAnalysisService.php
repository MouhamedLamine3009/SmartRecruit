<?php

namespace App\Services;

use App\Models\Candidature;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser;

class CvAnalysisService
{
    private string $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';


    /**
     * Analyse automatique d'un CV par rapport à une offre.
     *
     * Retourne un tableau issu du JSON de l'IA (ou fallback en cas d'erreur).
     */
    public function analyze(string $cvText, string $jobDescription): array
    {
        if (trim($cvText) === '' || trim($jobDescription) === '') {
            return [
                'score' => 5,
                'niveau' => 'Non qualifié',
                'badge_color' => 'red',
                'justification' => 'CV illisible ou non extrait / description offre manquante.',
                'breakdown' => [
                    'experience' => 1,
                    'hard_skills' => 1,
                    'projects' => 1,
                    'soft_skills' => 2,
                ],
            ];
        }

        try {

            $apiKey = (string) config('services.groq.api_key');
            if ($apiKey === '') {
                return $this->scoreErreurAnalyse();
            }

            $model = (string) config('services.groq.model', 'llama-3.3-70b-versatile');

            $systemPrompt = $this->buildSystemPrompt();
            $userPrompt = $this->buildUserPrompt($cvText, $jobDescription);

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type'  => 'application/json',
            ])
                ->timeout(60)
                ->post($this->apiUrl, [
                    'model'       => $model,
                    'max_tokens'  => 1000,
                    'temperature' => 0.2,
                    'messages'    => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                ]);

            if ($response->failed()) {
                Log::error('CvAnalysisService analyze(): API request failed', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                return $this->scoreErreurAnalyse();
            }

            $content = $response->json('choices.0.message.content');
            if (!is_string($content) || trim($content) === '') {
                return $this->scoreErreurAnalyse();
            }

            // Robustesse: certains LLM encapsulent le JSON dans des fences.
            $content = preg_replace('/```json\s*/i', '', $content);
            $content = preg_replace('/```/i', '', $content);
            $content = trim($content);

            $data = json_decode($content, true);
            if (!is_array($data)) {
                return $this->scoreErreurAnalyse();
            }

            // Validation minimale du schéma attendu.
            foreach (['score', 'niveau', 'badge_color', 'justification', 'breakdown'] as $key) {
                if (!array_key_exists($key, $data)) {
                    return $this->scoreErreurAnalyse();
                }
            }
            if (!is_array($data['breakdown'])) {
                return $this->scoreErreurAnalyse();
            }

            foreach (['experience', 'hard_skills', 'projects', 'soft_skills'] as $key) {
                if (!array_key_exists($key, $data['breakdown'])) {
                    return $this->scoreErreurAnalyse();
                }
            }

            // Normalisation badge_color au cas où l'IA se trompe.
            $data['badge_color'] = $this->badgeColorFromNiveau((string) ($data['niveau'] ?? ''));
            $data['niveau'] = $this->normalizeNiveau((string) ($data['niveau'] ?? ''));

            // Clamp des scores numériques pour éviter des valeurs invalides.
            $data['score'] = $this->clampInt((int) ($data['score'] ?? 0), 0, 100);
            $data['breakdown']['experience'] = $this->clampInt((int) ($data['breakdown']['experience'] ?? 0), 0, 40);
            $data['breakdown']['hard_skills'] = $this->clampInt((int) ($data['breakdown']['hard_skills'] ?? 0), 0, 30);
            $data['breakdown']['projects'] = $this->clampInt((int) ($data['breakdown']['projects'] ?? 0), 0, 15);
            $data['breakdown']['soft_skills'] = $this->clampInt((int) ($data['breakdown']['soft_skills'] ?? 0), 0, 15);

            // STRICT: le score doit correspondre à la somme des sous-scores.
            $sum = (int) $data['breakdown']['experience']
                + (int) $data['breakdown']['hard_skills']
                + (int) $data['breakdown']['projects']
                + (int) $data['breakdown']['soft_skills'];

            $data['score'] = $this->clampInt($sum, 0, 100);

            // Compatibilité affichage: recalculer niveau + badge à partir du score final.
            $data['niveau'] = $this->niveauFromScore((int) $data['score']);
            $data['badge_color'] = $this->badgeColorFromScore((int) $data['score']);





            return $data;
        } catch (\Throwable $e) {
            Log::error('CvAnalysisService analyze(): exception', [
                'error' => $e->getMessage(),
            ]);

            return $this->scoreErreurAnalyse();
        }
    }

    /**
     * Fallback si l'analyse échoue.
     */
    private function scoreErreurAnalyse(): array
    {
        return [
            'score' => 0,
            'niveau' => "Erreur d'analyse",
            'badge_color' => 'red',
            'justification' => "Erreur d'analyse",
            'breakdown' => [
                'experience' => 0,
                'hard_skills' => 0,
                'projects' => 0,
                'soft_skills' => 0,
            ],
        ];
    }

    private function buildSystemPrompt(): string
    {
        // Prompt strict: JSON pur, aucun texte autour.
        return implode("\n", [
            'Tu es un moteur de scoring RH automatique.',
            'TÂCHE: évaluer le CV d\'un candidat par rapport à une offre d\'emploi.',
            '',
            'EXIGENCES DE FORMAT (OBLIGATOIRE):',
            '- Répondre UNIQUEMENT avec un JSON pur.',
            '- Aucun markdown, aucune balise ```.',
            '- Aucun texte avant/après le JSON.',
            '',
            'ÉCHELLE (0-100):',
            '- 30 à 55 => Niveau Junior / Débutant',
            '- 56 à 79 => Niveau Intermédiaire / Confirmé',
            '- 80 à 100 => Niveau Senior',
            '- Moins de 30 => Non qualifié',
            '',
            'RÈGLES DE SCORING (CUMULATIF => TOTAL=100):',
            '- Expérience Professionnelle (max 40):',
            '  * Junior: 10-20',
            '  * Intermédiaire: 21-32',
            '  * Senior: 33-40',
            '- Compétences Techniques / Hard Skills (max 30):',
            '  * Correspondance directe aux technos demandées dans l\'offre (ex: Laravel, Livewire, etc.).',
            '- Projets et Réalisations (max 15):',
            '  * Académiques: max 5',
            '  * Applications en prod: max 10',
            '  * Architectures complexes: max 15',
            '- Soft Skills et Posture (max 15):',
            '  * Autonomie, leadership, mentoring.',
            '',
            'COULEUR BADGE:',
            '- blue pour Junior',
            '- orange pour Intermédiaire',
            '- green pour Senior',
            '- red pour Non qualifié',
            '',
            'SCHÉMA JSON ATTENDU:',
            '{',
            '  "score": 75,',
            '  "niveau": "Intermédiaire",',
            '  "badge_color": "orange",',
            '  "justification": "...",',
            '  "breakdown": {',
            '    "experience": 25,',
            '    "hard_skills": 22,',
            '    "projects": 13,',
            '    "soft_skills": 15',
            '  }',
            '}',
            '',
            'CONTRAINTES:',
            '- justification: doit citer les éléments pertinents du CV en lien avec l\'offre.',
            '- breakdown: valeurs numériques cohérentes avec les maxima.',
            '- Le score total doit correspondre à la somme des sous-scores (STRICT: score = experience + hard_skills + projects + soft_skills).',
        ]);
    }

    private function buildUserPrompt(string $cvText, string $jobDescription): string
    {
        return implode("\n", [
            'OFFRE D\'EMPLOI:',
            $jobDescription,
            '',
            'CV DU CANDIDAT:',
            $cvText,
            '',
            'INSTRUCTIONS:',
            '- Déduis le niveau (Junior/Intermédiaire/Senior/Non qualifié).',
            '- Calcule score (0-100) avec la ventilation imposée (breakdown).',
            '- Retourne UNIQUEMENT le JSON conforme au schéma.',
        ]);
    }

    private function clampInt(int $value, int $min, int $max): int
    {
        return max($min, min($max, $value));
    }

    private function normalizeNiveau(string $niveau): string
    {
        $niveauNorm = mb_strtolower(trim($niveau));

        return match (true) {
            str_contains($niveauNorm, 'junior') || str_contains($niveauNorm, 'début') => 'Junior',
            str_contains($niveauNorm, 'interm') || str_contains($niveauNorm, 'confirm') => 'Intermédiaire',
            str_contains($niveauNorm, 'senior') => 'Senior',
            str_contains($niveauNorm, 'non') || str_contains($niveauNorm, 'inad') => 'Non qualifié',
            default => $niveau,
        };
    }

    private function badgeColorFromNiveau(string $niveau): string
    {
        return match (mb_strtolower($niveau)) {
            'junior' => 'blue',
            'intermédiaire', 'intermediaire' => 'orange',
            'senior' => 'green',
            'non qualifié', 'non qualifie' => 'red',
            default => 'red',
        };
    }

    private function niveauFromScore(int $score): string
    {
        if ($score < 30) {
            return 'Non qualifié';
        }

        if ($score <= 55) {
            return 'Junior';
        }

        if ($score <= 79) {
            return 'Intermédiaire';
        }

        return 'Senior';
    }

    private function badgeColorFromScore(int $score): string
    {
        return match (true) {
            $score < 30 => 'red',
            $score <= 55 => 'blue',
            $score <= 79 => 'orange',
            default => 'green',
        };
    }


    /**
     * Compatibilité avec le code existant.
     * Le job actuel appelle cette méthode, mais sa logique d\'application DB/stockage
     * n\'est pas définie dans votre brief.
     */
    public function remplirScoreManquant(Candidature $candidature): ?array
    {
        try {
            $candidature->loadMissing(['offre']);

            $donneesCv = $candidature->donnees_cv ?? [];

            // 1) Construire le texte CV: d'abord donnees_cv si présent, sinon depuis cv_path.
            $cvText = '';
            if (is_array($donneesCv)) {
                $cvText = (string) ($donneesCv['cv_text'] ?? $donneesCv['cv'] ?? $donneesCv['texte_cv'] ?? '');
            }

            if (trim($cvText) === '' && !empty($candidature->cv_path)) {
                $cvText = $this->extractTextFromCvPath((string) $candidature->cv_path);
            }

            // 2) Description offre
            $jobDescription = (string) ($candidature->offre?->description ?? $candidature->offre?->profil_recherche ?? '');

            // 3) Analyse
            $result = $this->analyze(trim($cvText) === '' ? '' : $cvText, $jobDescription);

            // 4) Persist en base
            $candidature->update([
                'score' => (int) ($result['score'] ?? 0),
                'donnees_cv' => array_merge(is_array($donneesCv) ? $donneesCv : [], [
                    'ia_result' => $result,
                    'cv_text_extrait' => trim((string) $cvText) !== '' ? true : false,
                ]),
                'commentaire_recruteur' => $result['justification'] ?? null,
            ]);

            return $result;
        } catch (\Throwable $e) {
            Log::error('CvAnalysisService remplirScoreManquant(): exception', [
                'candidature_id' => $candidature->id,
                'error' => $e->getMessage(),
            ]);

            return $this->scoreErreurAnalyse();
        }
    }

    private function extractTextFromCvPath(string $cvPath): string
    {
        $storageDisk = 'private';

        // cv_path peut être soit un chemin relatif, soit déjà un nom de fichier relatif à /storage/app/private
        $normalized = ltrim(str_replace('\\', '/', $cvPath), '/');

        try {
            if (!Storage::disk($storageDisk)->exists($normalized)) {
                return '';
            }

            $absolutePath = Storage::disk($storageDisk)->path($normalized);
            if (!is_file($absolutePath)) {
                return '';
            }

            $ext = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));

            return match ($ext) {
                'pdf'  => $this->extractTextFromPdf($absolutePath),
                'doc'  => $this->extractTextFromDoc($absolutePath),
                'docx' => $this->extractTextFromDocx($absolutePath),
                default => '',
            };
        } catch (\Throwable $e) {
            Log::error('CvAnalysisService extractTextFromCvPath(): exception', [
                'cv_path' => $cvPath,
                'error' => $e->getMessage(),
            ]);

            return '';
        }
    }

    private function extractTextFromPdf(string $absolutePath): string
    {
        $outFile = tempnam(sys_get_temp_dir(), 'cv_pdf_');
        if ($outFile === false) {
            return '';
        }

        $fallbackFromPdftotext = '';
        $fallbackFromParser = '';

        try {
            // 1) pdftotext (si poppler est installé sur la machine)
            $cmd = 'pdftotext -layout ' . escapeshellarg($absolutePath) . ' ' . escapeshellarg($outFile);
            exec($cmd, $output, $exitCode);

            if (is_file($outFile)) {
                $txt = file_get_contents($outFile);
                if (is_string($txt)) {
                    $fallbackFromPdftotext = $txt;
                }
            }

            if ($exitCode !== 0) {
                Log::warning('CvAnalysisService: pdftotext failed', [
                    'exit_code' => $exitCode,
                    'path' => $absolutePath,
                ]);
            }

            // 2) Smalot PDF Parser
            $parser = new Parser();
            $pdf = $parser->parseFile($absolutePath);
            $fallbackFromParser = (string) $pdf->getText();

            $fallbackFromParser = trim($fallbackFromParser);
            $fallbackFromPdftotext = is_string($fallbackFromPdftotext) ? trim($fallbackFromPdftotext) : '';

            // Priorité: parser (souvent mieux structuré), sinon pdftotext.
            if ($fallbackFromParser !== '') {
                return $fallbackFromParser;
            }

            if ($fallbackFromPdftotext !== '') {
                return $fallbackFromPdftotext;
            }

            return '';
        } catch (\Throwable $e) {
            Log::error('CvAnalysisService: Erreur lors de l\'extraction PDF', [
                'path' => $absolutePath,
                'error' => $e->getMessage(),
            ]);

            return '';
        } finally {
            @unlink($outFile);
        }
    }

    private function extractTextFromDoc(string $absolutePath): string
    {
        // Sur Windows, catdoc est rarement présent. 
        $outFile = tempnam(sys_get_temp_dir(), 'cv_doc_');
        if ($outFile === false) {
            return '';
        }

        try {
            // Tentative via catdoc
            $cmd = "catdoc -w " . escapeshellarg($absolutePath) . " > " . escapeshellarg($outFile);
            exec($cmd, $output, $exitCode);

            if (is_file($outFile)) {
                $txt = file_get_contents($outFile);
                if (is_string($txt) && trim($txt) !== '') {
                    return $txt;
                }
            }

            return '';
        } finally {
            @unlink($outFile);
        }
    }

    private function extractTextFromDocx(string $absolutePath): string
    {
        // Extraction native PHP pour les .docx (fichiers XML zippés)
        // Cela fonctionne sur Windows/XAMPP sans installer d'outils tiers.
        $striped_content = '';
        $content = '';

        if (!$absolutePath || !file_exists($absolutePath)) {
            return '';
        }

        $zip = new \ZipArchive();
        if ($zip->open($absolutePath) === true) {
            if (($index = $zip->locateName('word/document.xml')) !== false) {
                $data = $zip->getFromIndex($index);
                $zip->close();
                
                // Nettoyage des balises XML pour ne garder que le texte
                $content = str_replace(['<w:p', '</w:p>', '<w:br'], ["\n<w:p", "</w:p>\n", "\n<w:br"], $data);
                $striped_content = strip_tags($content);
                return trim($striped_content);
            }
            $zip->close();
        }

        Log::error("CvAnalysisService: Impossible de lire le fichier .docx nativement", ['path' => $absolutePath]);
        return '';
    }
}
