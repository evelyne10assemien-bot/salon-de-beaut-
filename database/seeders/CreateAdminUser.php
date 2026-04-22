<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur admin avec un mot de passe correct
        User::updateOrCreate(
            ['email' => 'admin@salon.com'],
            [
                'name' => 'Administrateur',
                'email' => 'admin@salon.com',
                'password' => Hash::make('password'),
            ]
        );

        // Créer un utilisateur de test
        User::updateOrCreate(
            ['email' => 'test@salon.com'],
            [
                'name' => 'Utilisateur Test',
                'email' => 'test@salon.com',
                'password' => Hash::make('12345678'),
            ]
        );

        $this->command->info('Utilisateurs créés avec succès !');
        $this->command->info('Email: admin@salon.com | Mot de passe: password');
        $this->command->info('Email: test@salon.com | Mot de passe: 12345678');
    }
}
