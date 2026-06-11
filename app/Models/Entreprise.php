<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entreprise extends Model
{
    protected $fillable = [
        'user_id',
        'nom',
        'logo',
        'adresse',
        'description',
        'ambitions',
        'site_web',
    ];

    /**
     * L'entreprise appartient a un utilisateur (recruteur).
     */
    public function recruteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
