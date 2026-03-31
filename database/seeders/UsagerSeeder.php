<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usager;

class UsagerSeeder extends Seeder
{
    public function run(): void
    {
        $usagers = [
            [
                'nom' => 'KOUADIO',
                'prenom' => 'Jean-Baptiste',
                'contact' => '0700000101',
                'type_usager' => 'Particulier',
                'structure' => null,
                'service' => null,
            ],
            [
                'nom' => 'MINISTERE',
                'prenom' => 'Direction Régionale',
                'contact' => '0700000102',
                'type_usager' => 'Direction_regionale',
                'structure' => 'Ministère de l\'Education',
                'service' => 'DRH',
            ],
            [
                'nom' => 'ENTREPRISE',
                'prenom' => 'ABC SA',
                'contact' => '0700000103',
                'type_usager' => 'Structure',
                'structure' => 'ABC SA',
                'service' => 'Service Juridique',
            ],
        ];

        foreach ($usagers as $usager) {
            Usager::create($usager);
        }

        $this->command->info('✓ 3 usagers créés pour les tests de courriers');
    }
}
