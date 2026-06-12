<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OffreController extends Controller
{
    /**
     * Liste publique des offres publiees
     */
    public function listePublique()
    {
        $offres = Offre::publiees()
                       ->nonExpirees()
                       ->with('recruteur.entreprise')
                       ->latest()
                       ->paginate(12);

        return view('offres.index', compact('offres'));
    }




    /**
     * Liste des offres (pour recruteur)
     */
    public function index()
    {
        $offres = Offre::where('user_id', Auth::id())
                       ->latest()
                       ->paginate(15);
        return view('recruteur.offres.index', compact('offres'));
    }

    /**
     * Formulaire creation d'offre
     */
    public function create()
    {
        return view('recruteur.offres.create');
    }

    /**
     * Sauvegarder une nouvelle offre
     */
    public function store(Request $request)
    {
        // Valider les donnees du formulaire
        $validated = $request->validate([
            'titre'                => 'required|string|max:255',
            'description'          => 'required|string',
            'profil_recherche'     => 'required|string',
            'competences_requises' => 'required|string',
            'niveau_experience'    => 'required|string',
            'type_contrat'         => 'required|string',
            'localisation'         => 'nullable|string|max:255',
            'date_cloture'         => 'nullable|date|after:today',
            'statut'               => 'required|in:brouillon,publiee',
        ]);

        // Ajouter l'ID du recruteur
        $validated['user_id'] = Auth::id();

        // Creer l'offre dans la base de donnees
        Offre::create($validated);

        return redirect()->route('recruteur.offres.index')
                         ->with('success', 'Offre creee avec succes !');
    }

    /**
     * Voir une offre en detail (public)
     */
    public function show(Offre $offre)
    {
        // Verifier que l'offre est publiee (sauf pour les recruteurs)
        if ($offre->statut !== 'publiee' && !(Auth::user() && Auth::user()->role === 'recruteur')) {


            abort(404);
        }

        $offre->load('recruteur.entreprise');

        return view('offres.show', compact('offre'));
    }

    /**
     * Formulaire de modification
     */
    public function edit(Offre $offre)
    {
        // Verifier que c'est bien son offre
        if ($offre->user_id !== Auth::id() && !(Auth::user() && Auth::user()->role === 'admin')) {
            abort(403);
        }


        return view('recruteur.offres.edit', compact('offre'));
    }

    /**
     * Mettre a jour l'offre
     */
    public function update(Request $request, Offre $offre)
    {
        $validated = $request->validate([
            'titre'                => 'required|string|max:255',
            'description'          => 'required|string',
            'profil_recherche'     => 'required|string',
            'competences_requises' => 'required|string',
            'niveau_experience'    => 'required|string',
            'type_contrat'         => 'required|string',
            'localisation'         => 'nullable|string|max:255',
            'date_cloture'         => 'nullable|date',
            'statut'               => 'required|in:brouillon,publiee,archivee',
        ]);

        $offre->update($validated);

        return redirect()->route('recruteur.offres.index')
                         ->with('success', 'Offre mise a jour !');
    }

    /**
     * Supprimer l'offre
     */
    public function destroy(Offre $offre)
    {
        $offre->delete();
        return redirect()->route('recruteur.offres.index')
                         ->with('success', 'Offre supprimee.');
    }
}
