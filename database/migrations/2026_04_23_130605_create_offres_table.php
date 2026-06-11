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
        Schema::create('offres', function (Blueprint $table) {
            $table->id();

            // Informations de l'offre
            $table->string('titre');                    // ex: "Developpeur PHP"
            $table->text('description');               // description du poste
            $table->text('profil_recherche');          // profil du candidat ideal
            $table->text('competences_requises');      // competences necessaires
            $table->string('niveau_experience');       // ex: "Junior", "Senior"
            $table->string('type_contrat');            // CDI, CDD, Stage...
            $table->string('localisation')->nullable();
            $table->date('date_cloture')->nullable();  // date limite pour postuler

            // Statut : 'brouillon', 'publiee', 'archivee'
            $table->enum('statut', ['brouillon', 'publiee', 'archivee'])
                  ->default('brouillon');

            // Qui a cree cette offre
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offres');
    }
};

