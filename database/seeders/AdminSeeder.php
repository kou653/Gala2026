<?php

namespace Database\Seeders;

use App\Models\Gala;
use App\Models\TypeTicket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création du gala
        $gala = Gala::firstOrCreate([
            'annee' => '2022-2023',
        ], [
            'nomPco1' => 'Atta Adjoumani',
            'nomPco2' => 'Brye Oceanne',
            'nbPlace' => 200
        ]);

        $gala = Gala::firstOrCreate([
            'annee' => '2024-2025',
        ], [
            'nomPco1' => 'BOKA Anessi',
            'nomPco2' => 'YORO Laura',
            'nbPlace' => 200
        ]);

        // Création des rôles
        $roles = ['Super@Administrateur', 'Administrateur', 'Caissiere', 'Controlleur', 'participant'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Utilisateur Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'adminGala@C2E.com'],
            [
                'name' => '@dmin.istrateur',
                'password' => Hash::make(env('DEFAULT_ADMIN_PASSWORD', '@Gala@2k22@')),
                'isAdmin' => true
            ]
        );
        $superAdmin->assignRole('Super@Administrateur');

        // Autres utilisateurs
        $users = [
            [
                'name' => '@Caissiere',
                'email' => 'adminGala@C2Ecaisse.com',
                'role' => 'Caissiere'
            ],
            [
                'name' => '@Participant',
                'email' => 'adminGala@C2Eparticipant.com',
                'role' => 'participant'
            ],
            [
                'name' => '@Controlleur',
                'email' => 'adminGala@C2Econtrolleur.com',
                'role' => 'Controlleur'
            ],
            [
                'name' => 'Super@dministrateur',
                'email' => 'adminGala@C2Eadmin.com',
                'role' => 'Super@Administrateur'
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make(env('DEFAULT_ADMIN_PASSWORD', '@Gala@2k22@')),
                    'isAdmin' => true
                ]
            );
            $user->assignRole($data['role']);
        }

        // Création des types de tickets
        $tickets = [
            ['libelle' => 'solo interne', 'prix' => 15000],
            ['libelle' => 'solo externe', 'prix' => 15000],
            ['libelle' => 'couple interne', 'prix' => 35000],   
            ['libelle' => 'couple mixte', 'prix' => 40000],
            ['libelle' => 'couple externe', 'prix' => 40000],
            ['libelle' => 'duo interne', 'prix' => 35000],
        ];

        foreach ($tickets as $ticket) {
            TypeTicket::firstOrCreate([
                'libelle' => $ticket['libelle'],
                'gala_id' => $gala->id
            ], [
                'prix' => $ticket['prix']
            ]);
        }

        // Message de confirmation
        $this->command->info('AdminSeeder exécuté avec succès.');
    }
}
