<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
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
                'service_aff' => 'SDPAA',
                'is_active'   => true,
            ],
        ];

        foreach ($utilisateurs as $data) {
            User::updateOrCreate(['login' => $data['login']], $data);
        }

        $this->command->info('✓ 3 utilisateurs créés (admin / a.kouame / m.bamba)');
    }
}
