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
        Schema::create('entreprises', function (Blueprint $table) {
            $table->id();

            // Liaison vers le recruteur (un recruteur = une entreprise)
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('nom');
            $table->string('logo')->nullable();           // chemin du logo stocke
            $table->string('adresse')->nullable();
            $table->text('description')->nullable();      // objectifs de l'entreprise
            $table->text('ambitions')->nullable();        // ambitions
            $table->string('site_web')->nullable();       // URL du site

            $table->timestamps();

            // Un seul profil entreprise par recruteur
            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entreprises');
    }
};
