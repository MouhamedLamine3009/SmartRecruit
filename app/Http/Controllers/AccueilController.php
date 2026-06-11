<?php

namespace App\Http\Controllers;

use App\Models\Offre;

class AccueilController extends Controller
{
    public function index()
    {
        // Recuperer toutes les offres publiees, les plus recentes en premier
        $offers = Offre::publiees()
                       ->latest()
                       ->limit(6)
                       ->get();

        // Envoyer les offres a la vue
        return view('welcome', compact('offers'));
    }
}

