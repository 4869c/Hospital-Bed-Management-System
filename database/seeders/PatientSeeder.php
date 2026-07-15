<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['nom' => 'Amina El Idrissi', 'adresse' => '12 Rue Atlas, Casablanca'],
            ['nom' => 'Youssef Benali', 'adresse' => '8 Avenue Hassan II, Rabat'],
            ['nom' => 'Salma Alaoui', 'adresse' => '22 Rue Al Massira, Marrakech'],
            ['nom' => 'Omar Tazi', 'adresse' => '5 Boulevard Mohammed V, Fes'],
        ] as $patient) {
            Patient::query()->firstOrCreate(['nom' => $patient['nom']], $patient);
        }
    }
}
