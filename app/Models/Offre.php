<?php

namespace App\Models;

use App\Models\Candidature;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Offre extends Model
{
    use HasFactory;


    // Ces colonnes peuvent etre remplies en masse
    protected $fillable = [
        'titre',
        'description',
        'profil_recherche',
        'competences_requises',
        'niveau_experience',
        'type_contrat',
        'localisation',
        'date_cloture',
        'statut',
        'user_id',
    ];

    protected $casts = [
        'date_cloture' => 'date',
    ];

    // ======= RELATIONS =======

    /**
     * Une offre appartient a un utilisateur (recruteur)
     */
    public function recruteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Une offre peut avoir plusieurs candidatures
     */
    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }

    // ======= SCOPES (filtres reutilisables) =======

    /**
     * Filtrer seulement les offres publiees
     * Utilisation : Offre::publiees()->get()
     */
    public function scopePubliees($query)
    {
        return $query->where('statut', 'publiee');
    }

    /**
     * Exclure les offres expirées (date_cloture < aujourd'hui)
     */
    public function scopeNonExpirees($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('date_cloture')
              ->orWhereDate('date_cloture', '>=', now());
        });
    }





    /**
     * Obtenir les competences sous forme de tableau
     */
    public function getCompetencesArrayAttribute(): array
    {
        return array_map('trim', explode(',', $this->competences_requises));
    }

    /**
     * Obtenir la date de cloture formatee en francais
     * Format: "28 avril 2026"
     */
    public function getDateClotureFormateeFrAttribute(): string
    {
        if (!$this->date_cloture) {
            return '';
        }

        $months = [
            1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril',
            5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août',
            9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'
        ];

        $day = $this->date_cloture->format('d');
        $month = $months[(int)$this->date_cloture->format('m')];
        $year = $this->date_cloture->format('Y');

        return "{$day} {$month} {$year}";
    }
}

