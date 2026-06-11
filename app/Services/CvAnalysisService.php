<?php

namespace App\Services;

use App\Models\Candidature;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CvAnalysisService
{
    private string $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';
    private string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key');
    }

    /**
     * Fallback local pour calculer un score simple si l'API externe n'est pas disponible.
     * Retourne un tableau contenant 'donnees_cv' minimal et 'score' (int).
     */
    public function simpleScore(\App\Models\Candidature $candidature): array
    {
        try {
            $texteCv = $this->extraireTexteCV($candidature->cv_path) ?? '';
            $texteLettre = $candidature->lettre_motivation_path ? ($this->extraireTexteCV($candidature->lettre_motivation_path) ?? '') : '';
            $texte = trim($texteCv . "\n\n" . $texteLettre);

            $offre = $candidature->offre;
            $competencesRequises = array_map('trim', explode(',', $offre->competences_requises ?? ''));
            $matchCount = 0;
            $texteLow = strtolower($texte);

            foreach ($competencesRequises as $comp) {
                $compLow = strtolower($comp);
                if ($compLow === '') continue;
                if (strpos($texteLow, $compLow) !== false) {
                    $matchCount++;
                }
            }

            $competencesScore = !empty($competencesRequises) ? (int)(($matchCount / max(1, count($competencesRequises))) * 60) : 0;

            // Experience approximative: chercher chiffres d'années
            $annees = 0;
            if (preg_match('/(\d+)\s+ans|ann(e|ées)?/i', $texte, $m)) {
                $annees = (int)$m[1];
            }

            $niveauRequis = $offre->niveau_experience ?? '';
            $experienceScore = 20;
            if ($niveauRequis) {
                $niveau = strtolower($niveauRequis);
                if (in_array($niveau, ['junior', 'debutant'])) {
                    $experienceScore = $annees >= 0 ? 40 : 20;
                } elseif ($niveau === 'intermediaire') {
                    $experienceScore = $annees >= 2 ? 40 : ($annees >= 1 ? 20 : 0);
                } elseif (in_array($niveau, ['senior', 'confirme'])) {
                    $experienceScore = $annees >= 5 ? 40 : ($annees >= 3 ? 25 : 10);
                }
            }

            $score = min(100, max(0, $competencesScore + $experienceScore));

            return [
                'donnees_cv' => [
                    'texte' => substr($texte, 0, 3000),
                    'source' => [
                        'cv' => substr($texteCv, 0, 2000),
                        'lettre' => substr($texteLettre, 0, 2000),
                    ],
                ],
                'score' => $score,
            ];
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Fallback simpleScore failed: ' . $e->getMessage());
            return ['donnees_cv' => ['texte' => ''], 'score' => 0];
        }
    }

    /**
     * Analyser un CV et extraire les informations cles
     */
    public function analyserCv(Candidature $candidature): ?array
    {
        try {
            // Lire le contenu du fichier CV et de la lettre de motivation (si presente)
            $cvContenu = $this->extraireTexteCV($candidature->cv_path) ?? '';
            $lettreContenu = $candidature->lettre_motivation_path ? ($this->extraireTexteCV($candidature->lettre_motivation_path) ?? '') : '';

            if (empty(trim($cvContenu)) && empty(trim($lettreContenu))) {
                return null;
            }

            // Demander a Groq d'extraire les informations structurees
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type'  => 'application/json',
            ])->timeout(30)->post($this->apiUrl, [
                'model'      => 'llama-3.3-70b-versatile',
                'max_tokens' => 1000,
                'messages'   => [
                    [
                        'role'    => 'system',
                        'content' => 'Tu es un assistant specialise dans l\'analyse de CV.
Tu dois extraire les informations cles et retourner UNIQUEMENT
un objet JSON valide, sans texte avant ou apres.',
                    ],
                    [
                                        'role'    => 'user',
                                        'content' => "Analyse ce CV et la lettre de motivation (si presente) et retourne un JSON avec ces champs :
{
    \"nom\": \"nom complet\",
    \"email\": \"email\",
    \"telephone\": \"telephone\",
    \"competences\": [\"liste\", \"des\", \"competences\"],
    \"annees_experience\": 0,
    \"niveau_etudes\": \"Licence/Master/etc\",
    \"langues\": [\"Francais\", \"Anglais\"],
    \"dernier_poste\": \"titre du dernier poste\"
}

CV a analyser :\n{$cvContenu}\n\nLettre de motivation :\n{$lettreContenu}",
                    ],
                ],
            ]);

            if ($response->failed()) {
                return null;
            }

            $data   = $response->json();
            $texte  = $data['choices'][0]['message']['content'] ?? '';

            // Nettoyer et parser le JSON
            $texte  = preg_replace('/```json|```/', '', $texte);
            $texte  = trim($texte);

            return json_decode($texte, true);

        } catch (\Throwable $e) {
            Log::error('Erreur analyse CV: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Calcule le score de matching entre le CV et l'offre.
     */
    public function calculerScore(array $donneesCv, Candidature $candidature): int
    {
        $score = 0;
        $offre = $candidature->offre;

        $competencesRequises = array_map(
            'strtolower',
            array_map('trim', explode(',', $offre->competences_requises))
        );

        $competencesCandidat = array_map(
            'strtolower',
            $donneesCv['competences'] ?? []
        );

        if (!empty($competencesRequises)) {
            $matchCount = 0;
            foreach ($competencesRequises as $comp) {
                foreach ($competencesCandidat as $compCandidat) {
                    if (stripos($compCandidat, $comp) !== false || stripos($comp, $compCandidat) !== false) {
                        $matchCount++;
                        break;
                    }
                }
            }
            $score += (int)(($matchCount / count($competencesRequises)) * 60);
        }

        $experienceCandidat = (int)($donneesCv['annees_experience'] ?? 0);
        $niveauRequis = $offre->niveau_experience;

        $experienceScore = match(strtolower($niveauRequis)) {
            'junior', 'debutant'  => $experienceCandidat >= 0 ? 40 : 20,
            'intermediaire'       => $experienceCandidat >= 2 ? 40 : ($experienceCandidat >= 1 ? 20 : 0),
            'senior', 'confirme'  => $experienceCandidat >= 5 ? 40 : ($experienceCandidat >= 3 ? 25 : 10),
            default               => 20,
        };

        $score += $experienceScore;

        return min(100, max(0, $score));
    }

    /**
     * Analyse le CV ou renvoie un fallback de score lorsque l'analyse externe échoue.
     */
    public function analyserOuFallback(Candidature $candidature): array
    {
        $donneesCv = $this->analyserCv($candidature);

        if (is_array($donneesCv) && !empty($donneesCv)) {
            $score = $this->calculerScore($donneesCv, $candidature);
        } else {
            $fallback = $this->simpleScore($candidature);
            $donneesCv = $fallback['donnees_cv'];
            $score = $fallback['score'];
        }

        return [
            'donnees_cv' => $donneesCv,
            'score'      => $score,
        ];
    }

    public function remplirScoreManquant(Candidature $candidature): ?array
    {
        if ($candidature->score !== null) {
            return null;
        }

        $result = $this->analyserOuFallback($candidature);

        $update = [
            'donnees_cv' => $result['donnees_cv'],
            'score'      => $result['score'],
        ];

        if ($result['score'] >= 30 && in_array($candidature->statut, ['recu', 'en_examen'])) {
            $update['statut'] = 'preselectionne';
        }

        $candidature->update($update);

        return $result;
    }

    /**
     * Extraire le texte d'un fichier CV (PDF ou DOCX)
     */
    private function extraireTexteCV(string $cvPath): ?string
    {
        try {
            $fullPath = Storage::disk('private')->path($cvPath);
            $extension = pathinfo($fullPath, PATHINFO_EXTENSION);

            if ($extension === 'pdf') {
                return $this->extrairePdf($fullPath);
            } elseif (in_array($extension, ['doc', 'docx'])) {
                return $this->extraireDocx($fullPath);
            }

            return null;
        } catch (\Throwable $e) {
            Log::error('Erreur extraction texte CV: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Extraire le texte d'un PDF
     */
    private function extrairePdf(string $path): ?string
    {
        try {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf    = $parser->parseFile($path);
            return $pdf->getText();
        } catch (\Exception $e) {
            Log::warning('Impossible de parser le PDF: ' . $e->getMessage());
            return "CV PDF (extraction non disponible)";
        }
    }

    /**
     * Extraire le texte d'un DOCX
     */
    private function extraireDocx(string $path): ?string
    {
        try {
            $phpWord  = \PhpOffice\PhpWord\IOFactory::load($path);
            $texte    = '';

            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    if (method_exists($element, 'getText')) {
                        $texte .= $element->getText() . "\n";
                    }
                }
            }

            return $texte ?: null;
        } catch (\Throwable $e) {
            Log::warning('Impossible de parser le DOCX: ' . $e->getMessage());
            return "CV Word (extraction non disponible)";
        }
    }
}

