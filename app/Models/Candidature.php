<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Candidature extends Model
{
    use HasFactory;

// ======= ATTRIBUTS =======
    protected $fillable = [
        'user_id',
        'offre_id',
        'statut',
        'score',
        'cv_path',
        'lettre_motivation_path',
        'donnees_cv',
        'commentaire_recruteur',
        'pretention_salariale',
    ];

    protected $casts = [
        // Convertit automatiquement la colonne JSON en tableau PHP
        'donnees_cv' => 'array',
    ];

    // ======= RELATIONS =======

    /**
     * Une candidature appartient a un candidat (User)
     */
    public function candidat()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Une candidature est liee a une offre
     */
    public function offre()
    {
        return $this->belongsTo(Offre::class);
    }

    /**
     * Une candidature peut avoir plusieurs messages IA
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // ======= MÉTHODES UTILES =======

    /**
     * Obtenir un libelle lisible pour le statut
     */
    public function getStatutLabelAttribute(): string
    {
        $labels = [
            'recu'           => 'Reçu',
            'en_examen'      => 'En cours d\'examen',
            'preselectionne' => 'Préselectionné',
            'convoque'       => 'Convocation',
            'accepte'        => 'Accepté',
            'refuse'         => 'Refusé',
            'archive'        => 'Archive',
            'annule'         => 'Annulée',
        ];

        return $labels[$this->statut] ?? $this->statut;
    }

    /**
     * Obtenir la couleur CSS pour le badge de statut
     */
    public function getStatutColorAttribute(): string
    {
        $colors = [
            'recu'           => 'blue',
            'en_examen'      => 'yellow',
            'preselectionne' => 'purple',
            'convoque'       => 'green',
            'accepte'        => 'emerald',
            'refuse'         => 'red',
            'archive'        => 'gray',
            'annule'         => 'slate',
        ];

        return $colors[$this->statut] ?? 'gray';
    }
}

