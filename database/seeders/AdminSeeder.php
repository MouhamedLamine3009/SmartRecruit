<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        try {
            // Créer l'administrateur
            User::create([
                'name'     => 'Administrateur',
                'email'    => 'admin@gestion-candidatures.com',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
                'email_verified_at' => now(),
            ]);

            // Créer un recruteur de test
            User::create([
                'name'     => 'Recruteur Test',
                'email'    => 'recruteur@gestion-candidatures.com',
                'password' => Hash::make('password123'),
                'role'     => 'recruteur',
                'email_verified_at' => now(),
            ]);

            // Créer un candidat de test
            User::create([
                'name'     => 'Candidat Test',
                'email'    => 'candidat@gestion-candidatures.com',
                'password' => Hash::make('password123'),
                'role'     => 'candidat',
                'email_verified_at' => now(),
            ]);

            echo "✅ Utilisateurs de test créés !\n";
            echo "Admin     : admin@gestion-candidatures.com / password123\n";
            echo "Recruteur : recruteur@gestion-candidatures.com / password123\n";
            echo "Candidat  : candidat@gestion-candidatures.com / password123\n";
        } catch (\Exception $e) {
            echo "❌ Erreur lors de la création des utilisateurs: " . $e->getMessage() . "\n";
            throw $e;
        }
    }
}