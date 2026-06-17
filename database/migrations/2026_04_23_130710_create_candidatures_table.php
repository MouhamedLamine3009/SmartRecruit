<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();

            // Qui postule et pour quelle offre
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('offre_id')->constrained()->onDelete('cascade');

            // Le parcours du dossier
            $table->enum('statut', [
                'recu',
                'en_examen',
                'preselectionne',
                'convoque',
                'accepte',
                'refuse',
                'archive'
            ])->default('recu');

            // Le score automatique calcule par l'IA (sur 100)
            $table->integer('score')->nullable();

            // Chemins vers les fichiers uploades
            $table->string('cv_path');
            $table->string('lettre_motivation_path')->nullable();

            // Donnees extraites du CV par l'IA (stockees en JSON)
            $table->json('donnees_cv')->nullable();

            // Informations supplementaires
            $table->text('commentaire_recruteur')->nullable();
            $table->decimal('pretention_salariale', 10, 2)->nullable();

            $table->timestamps();

            // Un candidat ne peut postuler qu'une fois par offre
            $table->unique(['user_id', 'offre_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};

