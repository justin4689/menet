<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Service;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Services ──────────────────────────────────────────────────────
        $services = [
            [
                'intitule'     => 'Direction des Ressources Humaines (DRH)',
                'localisation' => 'Bâtiment A',
                'type_service' => 'DRH',
                'chef_service' => '',
            ],
            [
                'intitule'     => 'SDPAA - Sous-Direction Pédagogie & Aff. Admin.',
                'localisation' => 'Porte 39',
                'type_service' => 'Sous_direction',
                'chef_service' => '',
            ],
            [
                'intitule'     => 'SDPES - Sous-Direction Enseignement Secondaire',
                'localisation' => 'Porte 17',
                'type_service' => 'Sous_direction',
                'chef_service' => '',
            ],
            [
                'intitule'     => 'SDFPA - Sous-Direction Formation Prof.',
                'localisation' => 'Bâtiment B',
                'type_service' => 'Sous_direction',
                'chef_service' => '',
            ],
            [
                'intitule'     => 'SDPP - Sous-Direction Pédagogie Primaire',
                'localisation' => 'Bâtiment C',
                'type_service' => 'Sous_direction',
                'chef_service' => '',
            ],
            [
                'intitule'     => 'Service Courrier DRH',
                'localisation' => 'RDC',
                'type_service' => 'Service_rattache',
                'chef_service' => '',
            ],
            [
                'intitule'     => 'Service Informatique',
                'localisation' => 'Bâtiment D',
                'type_service' => 'Service_rattache',
                'chef_service' => '',
            ],
            [
                'intitule'     => 'SRC - Service des Ressources et Compétences',
                'localisation' => 'Porte 12',
                'type_service' => 'Service_rattache',
                'chef_service' => '',
            ],
        ];

        foreach ($services as $data) {
            Service::firstOrCreate(
                ['intitule' => $data['intitule']],
                $data
            );
        }

        // ── Utilisateurs ──────────────────────────────────────────────────
        $utilisateurs = [
            [
                'nom'         => 'ADMIN',
                'prenom'      => 'Système',
                'login'       => 'admin',
                'mdp'         => Hash::make('admin123'),
                'contact'     => '0700000001',
                'role'        => 'Admin',
                'service_aff' => 'Service Informatique',
                'is_active'   => true,
            ],
            [
                'nom'         => 'KOUAME',
                'prenom'      => 'Adjoua',
                'login'       => 'a.kouame',
                'mdp'         => Hash::make('courrier123'),
                'contact'     => '0700000002',
                'role'        => 'Agent_courrier',
                'service_aff' => 'Service Courrier DRH',
                'is_active'   => true,
            ],
            [
                'nom'         => 'BAMBA',
                'prenom'      => 'Moussa',
                'login'       => 'm.bamba',
                'mdp'         => Hash::make('service123'),
                'contact'     => '0700000003',
                'role'        => 'Agent_service',
                'service_aff' => 'SDPAA - Sous-Direction Pédagogie & Aff. Admin.',
                'is_active'   => true,
            ],
        ];

        foreach ($utilisateurs as $data) {
            User::updateOrCreate(
                ['login' => $data['login']],
                $data
            );
        }

        $this->command->info('✓ 8 services et 3 utilisateurs créés avec succès.');
    }
}