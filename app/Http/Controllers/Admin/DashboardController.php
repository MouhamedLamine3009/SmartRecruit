<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\Offre;
use App\Models\User;
use App\Models\Message;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCandidatures = Candidature::count();

        // Statistiques generales avec calculs avances
        $stats = [
            'total_candidatures'         => $totalCandidatures,
            'candidatures_cette_semaine' => Candidature::where('created_at', '>=', now()->startOfWeek())->count(),
            'candidatures_ce_mois'       => Candidature::where('created_at', '>=', now()->startOfMonth())->count(),
            'total_offres_publiees'      => Offre::publiees()->count(),
            'total_offres'               => Offre::count(),
            'total_recruteurs'           => User::where('role', 'recruteur')->count(),
            'total_candidats'            => User::where('role', 'candidat')->count(),
            'messages_envoyes'           => Message::where('statut_envoi', 'envoye')->count(),
            'messages_generees'          => Message::where('statut_envoi', 'genere')->count(),
            'messages_validees'          => Message::where('statut_envoi', 'valide')->count(),

            // Repartition par statut
            'par_statut' => Candidature::selectRaw('statut, count(*) as total')
                                       ->groupBy('statut')
                                       ->pluck('total', 'statut')
                                       ->toArray(),

            // Repartition messages par type
            'messages_par_type' => Message::selectRaw('type, count(*) as total')
                                          ->groupBy('type')
                                          ->pluck('total', 'type')
                                          ->toArray(),

            // Delai moyen de reponse (entre creation candidature et premier message envoye)
            'delai_moyen_reponse' => DB::table('candidatures')
                ->join('messages', 'candidatures.id', '=', 'messages.candidature_id')
                ->where('messages.statut_envoi', 'envoye')
                ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, candidatures.created_at, messages.date_envoi)) as delai')
                ->value('delai') ?? 0,

            // Taux de conversion
            'taux_conversion' => $totalCandidatures > 0
                ? round((Candidature::where('statut', 'convoque')->count() / $totalCandidatures) * 100, 1)
                : 0,
        ];

        // Candidatures recentes
        $dernieresCandidatures = Candidature::with(['candidat', 'offre'])
                                            ->latest()
                                            ->limit(10)
                                            ->get();

        // Logs de securite recents
        $logsSecurite = ActivityLog::with('user')
                                    ->latest()
                                    ->limit(8)
                                    ->get();

        return view('admin.dashboard', compact('stats', 'dernieresCandidatures', 'logsSecurite'));
    }

    /**
     * Gestion des utilisateurs (RBAC)
     */
    public function utilisateurs(Request $request)
    {
        $query = User::withCount('candidatures', 'offres')
                     ->latest();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('recherche')) {
            $search = $request->recherche;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $utilisateurs = $query->paginate(20);

        return view('admin.utilisateurs', compact('utilisateurs'));
    }

    /**
     * Mise a jour du role (RBAC)
     */
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,recruteur,candidat',
        ]);

        // Empecher la suppression de son propre role admin
        if ($user->id === Auth::id() && $request->role !== 'admin') {
            return back()->with('error', 'Vous ne pouvez pas retirer vos privileges admin.');
        }

        $user->update(['role' => $request->role]);

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'role_update',
            'description' => "Role de {$user->email} modifie en {$request->role}",
            'ip_address'  => $request->ip(),
        ]);

        return back()->with('success', 'Role mis a jour avec succes.');
    }

    /**
     * Suppression d'un utilisateur
     */
    public function destroyUser(Request $request, User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'user_delete',
            'description' => "Utilisateur {$user->email} supprime",
            'ip_address'  => $request->ip(),
        ]);

        $user->delete();

        return back()->with('success', 'Utilisateur supprime avec succes.');
    }

    /**
     * Parametres systeme
     */
    public function parametres()
    {
        return view('admin.parametres', [
            'groqApiKey' => config('services.groq.api_key'),
            'groqModel'  => config('services.groq.model', 'llama-3.3-70b-versatile'),
        ]);
    }

    /**
     * Mise a jour config API
     */
    public function updateApiConfig(Request $request)
    {
        $request->validate([
            'groq_api_key' => 'nullable|string',
            'groq_model'   => 'nullable|string',
        ]);

        // Mise a jour du .env via config (dans un vrai projet, utiliser un service ou cache config)
        // Ici on simule la mise a jour en mettant a jour le fichier .env ou en utilisant une table settings
        // Pour le memoire, on met a jour le fichier .env
        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);

        $keys = [
            'GROQ_API_KEY' => $request->groq_api_key,
            'GROQ_MODEL' => $request->groq_model,
        ];

        foreach ($keys as $key => $value) {
            if ($value) {
                if (str_contains($envContent, $key . '=')) {
                    $envContent = preg_replace("/{$key}=.*/", "{$key}=" . $value, $envContent);
                } else {
                    $envContent .= "\n{$key}=" . $value;
                }
            }
        }

        file_put_contents($envPath, $envContent);

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'config_update',
            'description' => "Configuration API IA mise a jour (Modele: {$request->groq_model})",
            'ip_address'  => $request->ip(),
        ]);

        return back()->with('success', 'Configuration API mise a jour. Veuillez vider le cache config.');
    }

    /**
     * Logs de securite
     */
    public function logs(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->paginate(30);
        $actions = ActivityLog::select('action')->distinct()->pluck('action');

        return view('admin.logs', compact('logs', 'actions'));
    }
}
