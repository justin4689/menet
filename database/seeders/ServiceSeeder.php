<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['intitule' => 'Service Informatique'],
            ['intitule' => 'Service Courrier DRH'],
            ['intitule' => 'SDPAA'],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['intitule' => $service['intitule']], $service);
        }

        $this->command->info('✓ Services créés avec succès');
    }
}
