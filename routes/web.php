<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Str;

// ==========================================
// ROUTES PUBLIQUES (sans connexion)
// ==========================================

// Connexion via Google (désactivée)
// Route::get('/auth/google', function () {
//     return Socialite::driver('google')->redirect();
// })->name('auth.google');
//
// Route::get('/auth/google/callback', function () {
//     try {
//         $googleUser = Socialite::driver('google')->user();
//
//         $user = User::updateOrCreate([
//             'email' => $googleUser->email,
//         ], [
//             'name' => $googleUser->name,
//             'password' => bcrypt(Str::random(24)),
//             'email_verified_at' => now(),
//         ]);
//
//         Auth::login($user);
//         return redirect()->intended('/dashboard');
//     } catch (\Exception $e) {
//         return redirect('/login')->with('error', 'Erreur de connexion avec Google.');
//     }
// });


// Page d'accueil avec la liste des offres
Route::get('/', function () {
    return view('welcome');
})->name('accueil');

Route::get('/accueil', function () { return redirect()->route('accueil'); });

// Redirection generique du tableau de bord (utilise par Fortify apres login/register)
Route::get('/dashboard', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->isRecruteur()) {
        return redirect()->route('recruteur.dashboard');
    }

    return redirect()->route('candidat.dashboard');
})->name('dashboard')->middleware('auth');

// Voir le detail d'une offre
Route::get('/offres/{offre}', [OffreController::class, 'show'])->name('offres.show');

// Liste publique des offres
Route::get('/offres', [OffreController::class, 'listePublique'])->name('offres.index');

// ==========================================
// ROUTES PUBLIQUES (Entreprise / A propos)
// ==========================================
Route::get('/entreprises', function () {
    $entreprises = \App\Models\Entreprise::query()->latest()->paginate(12);
    return view('entreprises.index', compact('entreprises'));
})->name('entreprises.index');

Route::get('/entreprises/{entreprise}/offres', function ($entreprise) {
    $entrepriseModel = $entreprise instanceof \App\Models\Entreprise
        ? $entreprise
        : \App\Models\Entreprise::findOrFail($entreprise);

    $offres = \App\Models\Offre::publiees()
        ->nonExpirees()
        ->where('user_id', $entrepriseModel->user_id)
        ->with('recruteur.entreprise')
        ->latest()
        ->paginate(12);

    return view('offres.index', compact('offres'));
})->name('entreprises.offres');






// ==========================================
// ROUTES CANDIDATS (connectes, role candidat)
// ==========================================


Route::middleware('auth')->group(function () {

    // Tableau de bord candidat
    Route::get('/candidat/dashboard', function () {
        return view('candidat.dashboard');
    })->name('candidat.dashboard');

    // Liste des offres (vue candidat)
    // -> permet d'aller directement sur la page Offres après clic "Parcourir les offres".
    Route::get('/candidat/offres', [OffreController::class, 'listePublique'])
        ->name('candidat.offres');

    // Postuler a une offre
    Route::get('/offres/{offre}/postuler', [CandidatureController::class, 'create'])
         ->name('candidatures.create');
    Route::post('/offres/{offre}/postuler', [CandidatureController::class, 'store'])
         ->name('candidatures.store');
    Route::post('/candidatures/{candidature}/annuler', [CandidatureController::class, 'annuler'])
         ->name('candidatures.annuler');

    // Voir ses propres candidatures
    Route::get('/candidat/mes-candidatures', [CandidatureController::class, 'mesCandidatures'])
         ->name('candidat.candidatures');

    // Profil candidat avec RGPD
    Route::get('/candidat/profil', function () {
        return view('candidat.profil');
    })->name('candidat.profil');

    Route::delete('/candidat/supprimer-compte', [CandidatureController::class, 'supprimerCompte'])
         ->name('candidat.supprimer-compte');
});

// ==========================================
// ROUTES RECRUTEURS
// ==========================================

Route::middleware(['auth', 'recruteur'])->prefix('recruteur')->name('recruteur.')->group(function () {

    // Tableau de bord recruteur
    Route::get('/dashboard', function () {
        return view('recruteur.dashboard');
    })->name('dashboard');

    // Gestion des offres d'emploi
    Route::resource('offres', OffreController::class)->except(['show']);

    // Gestion des candidatures
    Route::get('/candidatures', [CandidatureController::class, 'index'])->name('candidatures.index');
    Route::get('/candidatures/{candidature}', [CandidatureController::class, 'show'])->name('candidatures.show');

    // Changer le statut d'une candidature (declenche l'IA)
    Route::patch('/candidatures/{candidature}/statut', [CandidatureController::class, 'changerStatut'])
         ->name('candidatures.statut');

    // Messages IA
    Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{message}/valider', [MessageController::class, 'valider'])->name('messages.valider');
    Route::post('/messages/{message}/envoyer', [MessageController::class, 'envoyer'])->name('messages.envoyer');
    Route::put('/messages/{message}', [MessageController::class, 'update'])->name('messages.update');

    // Generation IA avec skeleton loader (endpoint AJAX/Livewire)
    Route::post('/candidatures/{candidature}/generer-message', [CandidatureController::class, 'genererMessage'])
         ->name('candidatures.generer-message');

    // Fichiers CV / Lettre stockes en disk `private`
    Route::get('/candidatures/{candidature}/cv', [\App\Http\Controllers\CandidatureFileController::class, 'downloadCv'])
         ->name('candidatures.cv');

    Route::get('/candidatures/{candidature}/cv/preview', [\App\Http\Controllers\CandidatureFileController::class, 'previewCv'])
         ->name('candidatures.cv.preview');

    Route::get('/candidatures/{candidature}/lettre', [\App\Http\Controllers\CandidatureFileController::class, 'downloadLettre'])
         ->name('candidatures.lettre');

    Route::get('/candidatures/{candidature}/lettre/preview', [\App\Http\Controllers\CandidatureFileController::class, 'previewLettre'])
         ->name('candidatures.lettre.preview');


    // Parametres entreprise
    Route::get('/entreprise', function () {
        return view('recruteur.entreprise');
    })->name('entreprise');
});


// ==========================================
// ROUTES ADMINISTRATEUR
// ==========================================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Tableau de bord admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Gestion des utilisateurs (RBAC)
    Route::get('/utilisateurs', [DashboardController::class, 'utilisateurs'])->name('utilisateurs');
    Route::patch('/utilisateurs/{user}/role', [DashboardController::class, 'updateRole'])->name('utilisateurs.role');
    Route::delete('/utilisateurs/{user}', [DashboardController::class, 'destroyUser'])->name('utilisateurs.destroy');

    // Parametres systeme (API IA, configuration)
    Route::get('/parametres', [DashboardController::class, 'parametres'])->name('parametres');
    Route::post('/parametres/api', [DashboardController::class, 'updateApiConfig'])->name('parametres.api');

    // Logs de securite
    Route::get('/logs', [DashboardController::class, 'logs'])->name('logs');
});

Route::get('/test-email', function () {
    Mail::to('test@example.com')->send(new WelcomeMail());
    
    return "L'email a ete envoye via Gmail SMTP ! Verifiez la boite de reception de test@example.com (ou votre compte Gmail pour les logs d'envoi).";
});
