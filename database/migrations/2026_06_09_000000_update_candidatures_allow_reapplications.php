<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('candidatures', function (Blueprint $table) {
            // ensure there is a simple index on user_id so dropping the composite unique
            // index does not collide with any FK/index requirements
            $table->index('user_id');
            $table->dropUnique(['user_id', 'offre_id']);
        });

DB::statement("ALTER TABLE `candidatures` MODIFY `statut` ENUM('recu','en_examen','preselectionne','convoque','accepte','refuse','archive','annule') NOT NULL DEFAULT 'recu'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('candidatures', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->unique(['user_id', 'offre_id']);
        });

DB::statement("ALTER TABLE `candidatures` MODIFY `statut` ENUM('recu','en_examen','preselectionne','convoque','accepte','refuse','archive') NOT NULL DEFAULT 'recu'");
    }
};
