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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            // A quelle candidature ce message est lie
            $table->foreignId('candidature_id')->constrained()->onDelete('cascade');

            // Type : 'accuse_reception', 'convocation', 'refus'
            $table->string('type');

            // Le contenu genere par l'IA
            $table->text('contenu');

            // Statut : 'genere' (brouillon IA), 'valide', 'envoye'
            $table->enum('statut_envoi', ['genere', 'valide', 'envoye'])
                  ->default('genere');

            // Quand l'email a ete envoye
            $table->timestamp('date_envoi')->nullable();

            // Qui a valide ce message
            $table->foreignId('valide_par')->nullable()
                  ->constrained('users')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};

