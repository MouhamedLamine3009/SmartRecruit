<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Force l'enum `candidatures.statut` pour inclure `accepte`.
     * Important: on ne modifie ni indexes ni contraintes FK pour éviter les erreurs MySQL.
     */
    public function up(): void
    {
        // Note: la liste ENUM doit correspondre aux statuts utilisés dans l'app.
        DB::statement("ALTER TABLE `candidatures` MODIFY `statut` ENUM('recu','en_examen','preselectionne','convoque','accepte','refuse','archive','annule') NOT NULL DEFAULT 'recu'");
    }

    public function down(): void
    {
        // Retour à l'état sans `accepte`.
        // (si vous préférez, on peut aussi conserver `accepte` ici, mais l'app en a besoin)
        DB::statement("ALTER TABLE `candidatures` MODIFY `statut` ENUM('recu','en_examen','preselectionne','convoque','refuse','archive','annule') NOT NULL DEFAULT 'recu'");
    }
};

