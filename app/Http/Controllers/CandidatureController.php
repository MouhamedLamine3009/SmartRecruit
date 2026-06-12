<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\User;
use App\Services\CvAnalysisService;
use App\Services\GroqService;
use App\Jobs\AnalyseCvJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    public function __construct(
        private CvAnalysisService $cvService,
        private GroqService $groqService
    ) {}

    /**
     * Formulaire de candidature
     */
    public function create(Offre $offre)
    {
        $annulationsCount = Candidature::where('user_id', Auth::id())
                                       ->where('offre_id', $offre->id)
                                       ->where('statut', 'annule')
                                       ->count();

        $existsActive = Candidature::where('user_id', Auth::id())
                                   ->where('offre_id', $offre->id)
                                   ->whereNotIn('statut', ['annule', 'refuse', 'archive'])
                                   ->exists();

        if ($existsActive) {
            return redirect()->route('candidat.candidatures')
                ->with('error', 'Vous avez déjà une candidature active pour cette offre.');
        }

        if ($annulationsCount >= 3) {
            return redirect()->route('offres.show', $offre)
                ->with('error', 'Vous avez atteint le nombre maximum d\'annulations pour cette offre.');
        }

        return view('candidatures.create', compact('offre', 'annulationsCount'));
    }

    /**
     * Sauvegarder la candidature + upload CV
     */
    public function store(Request $request, Offre $offre)
    {
        $request->validate([
            'cv'                  => 'required|file|mimes:pdf,doc,docx|max:5120',
            'lettre_motivation'   => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'pretention_salariale'=> 'nullable|numeric|min:0',
        ]);

        $annulationsCount = Candidature::where('user_id', Auth::id())
                                       ->where('offre_id', $offre->id)
                                       ->where('statut', 'annule')
                                       ->count();

        $existsActive = Candidature::where('user_id', Auth::id())
                                   ->where('offre_id', $offre->id)
                                   ->whereNotIn('statut', ['annule', 'refuse', 'archive'])
                                   ->exists();

        if ($existsActive) {
            return redirect()->route('candidat.candidatures')
                ->with('error', 'Vous avez déjà une candidature active pour cette offre.');
        }

        if ($annulationsCount >= 3) {
            return redirect()->route('offres.show', $offre)
                ->with('error', 'Vous avez atteint le nombre maximum d\'annulations pour cette offre.');
        }

        try {
            $cvFile = $request->file('cv');
            if (!$cvFile) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'CV introuvable dans la requête.');
            }

            // Utilisé seulement pour diagnostiquer des uploads qui échouent côté PHP.
            // (ne cassera pas l'app si log n'est pas activé)
            logger()->debug('CV upload diagnostics', [
                'cv_upload_error' => method_exists($cvFile, 'getError') ? $cvFile->getError() : null,
                'cv_upload_size' => $cvFile->getSize(),
                'cv_upload_mime' => $cvFile->getMimeType(),
                'cv_upload_original_name' => $cvFile->getClientOriginalName(),
            ]);

            $cvPath = $cvFile->store('cvs', 'private');

            $lettrePath = null;
            if ($request->hasFile('lettre_motivation')) {
                $lettreFile = $request->file('lettre_motivation');
                if (!$lettreFile) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Lettre de motivation introuvable dans la requête.');
                }

                logger()->debug('Lettre upload diagnostics', [
                    'lettre_upload_error' => method_exists($lettreFile, 'getError') ? $lettreFile->getError() : null,
                    'lettre_upload_size' => $lettreFile->getSize(),
                    'lettre_upload_mime' => $lettreFile->getMimeType(),
                    'lettre_upload_original_name' => $lettreFile->getClientOriginalName(),
                ]);

                $lettrePath = $lettreFile->store('lettres', 'private');
            }
        } catch (\Throwable $e) {
            // Logging détaillé pour diagnostiquer (taille PHP, permission disque, etc.)
            report($e);
            logger()->debug('PHP upload diagnostics', [
                'php_upload_max_filesize' => ini_get('upload_max_filesize'),
                'php_post_max_size' => ini_get('post_max_size'),
                'php_max_execution_time' => ini_get('max_execution_time'),
                'server_memory_limit' => ini_get('memory_limit'),
                'cv_original_name' => optional($request->file('cv'))->getClientOriginalName(),
                'cv_mime' => optional($request->file('cv'))->getMimeType(),
                'cv_size' => optional($request->file('cv'))->getSize(),
                'lettre_original_name' => optional($request->file('lettre_motivation'))->getClientOriginalName(),
                'lettre_mime' => optional($request->file('lettre_motivation'))->getMimeType(),
                'lettre_size' => optional($request->file('lettre_motivation'))->getSize(),
                'storage_private_root' => storage_path('app/private'),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de l\'upload des fichiers. Veuillez réessayer.');
        }

        $candidature = Candidature::create([
            'user_id'                => Auth::id(),
            'offre_id'               => $offre->id,
            'statut'                 => 'recu',
            'cv_path'                => $cvPath,
            'lettre_motivation_path' => $lettrePath,
            'pretention_salariale'   => $request->pretention_salariale,
        ]);

        // Dispatch synchronously so the score est disponible immédiatement
        AnalyseCvJob::dispatchSync($candidature);

        return redirect()->route('candidat.candidatures')
                         ->with('success', 'Votre candidature a été soumise avec succès !');
    }

    /**
     * Mes candidatures (espace candidat)
     */
    public function mesCandidatures()
    {
        $candidatures = Candidature::where('user_id', Auth::id())
                                   ->with(['offre', 'messages'])
                                   ->latest()
                                   ->get();

        return view('candidat.mes-candidatures', compact('candidatures'));
    }

    /**
     * Annuler une candidature par le candidat
     */
    public function annuler(Candidature $candidature)
    {
        if ($candidature->user_id !== Auth::id()) {
            abort(403);
        }

        if (in_array($candidature->statut, ['refuse', 'archive', 'annule'])) {
            return redirect()->route('candidat.candidatures')
                ->with('error', 'Cette candidature ne peut pas être annulée.');
        }

        $candidature->update(['statut' => 'annule']);

        return redirect()->route('candidat.candidatures')
                         ->with('success', 'Votre candidature a été annulée. Vous pouvez repostuler sur la même offre jusqu\'à 3 fois.');
    }

    /**
     * Liste des candidatures (espace recruteur)
     */
    public function index(Request $request)
    {
        $query = Candidature::with(['candidat', 'offre'])->latest();

        if ($request->filled('offre_id')) {
            $query->where('offre_id', $request->offre_id);
        }
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $candidatures = $query->paginate(20);
        $offres = Offre::publiees()->get();

        return view('recruteur.candidatures.index', compact('candidatures', 'offres'));
    }

    /**
     * Voir le detail d'une candidature
     */
    public function show(Candidature $candidature)
    {
        $candidature->load(['candidat', 'offre', 'messages.validateur']);

        if ($candidature->score === null && in_array($candidature->statut, ['recu', 'en_examen'])) {
            $this->cvService->remplirScoreManquant($candidature);
            $candidature->refresh();
        }

        return view('recruteur.candidatures.show', compact('candidature'));
    }

    /**
     * Changer le statut - Declenche la generation IA
     */
    public function changerStatut(Request $request, Candidature $candidature)
    {
        $request->validate([
            'statut' => 'required|in:recu,en_examen,preselectionne,convoque,accepte,refuse,archive',
        ]);


        $nouveauStatut = $request->statut;
        $candidature->update(['statut' => $nouveauStatut]);

        $messageGenere = null;

        // Pour le type message IA “acceptation”, garder la même logique que pour convocation/refus.
        // (la méthode genererMessage renvoie un objet Message si la génération est OK)


        if ($nouveauStatut === 'convoque') {
            $messageGenere = $this->groqService->genererMessage('convocation', $candidature);
        } elseif ($nouveauStatut === 'refuse') {
            $messageGenere = $this->groqService->genererMessage('refus', $candidature);
        } elseif ($nouveauStatut === 'accepte') {
            $messageGenere = $this->groqService->genererMessage('acceptation', $candidature);
        }


        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'        => true,
                'message'        => 'Statut mis a jour',
                'message_genere' => $messageGenere,
            ]);
        }

        return redirect()->route('recruteur.candidatures.show', $candidature)
                         ->with('success', 'Statut mis a jour avec succes.');
    }

    /**
     * Endpoint AJAX pour generer un message IA
     */
    public function genererMessage(Request $request, Candidature $candidature)
    {
        $request->validate([
            'type' => 'required|in:accuse_reception,convocation,refus',
        ]);

        $message = $this->groqService->genererMessage($request->type, $candidature);

        if (!$message) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la generation',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => [
                'id'      => $message->id,
                'type'    => $message->type,
                'contenu' => $message->contenu,
            ],
        ]);
    }

    /**
     * Suppression du compte candidat (RGPD)
     */
    public function supprimerCompte(Request $request)
    {
        $user = Auth::user();

        foreach ($user->candidatures as $candidature) {
            if ($candidature->cv_path) {
                Storage::disk('private')->delete($candidature->cv_path);
            }
            if ($candidature->lettre_motivation_path) {
                Storage::disk('private')->delete($candidature->lettre_motivation_path);
            }
            $candidature->messages()->delete();
            $candidature->delete();
        }

        Auth::logout();
        $user->delete();

        return redirect()->route('accueil')
                         ->with('success', 'Votre compte et toutes vos donnees ont ete supprimes.');
    }
}
