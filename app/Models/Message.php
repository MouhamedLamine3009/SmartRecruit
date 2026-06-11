<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidature_id',
        'type',
        'contenu',
        'statut_envoi',
        'date_envoi',
        'valide_par',
    ];

    protected $casts = [
        'date_envoi' => 'datetime',
    ];

    public function candidature()
    {
        return $this->belongsTo(Candidature::class);
    }

    public function validateur()
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    /**
     * Libelle du type de message
     */
    public function getTypeLabelAttribute(): string
    {
        $labels = [
            'accuse_reception' => 'Accuse de reception',
            'convocation'      => 'Convocation',
            'refus'            => 'Refus',
        ];

        return $labels[$this->type] ?? $this->type;
    }
}

