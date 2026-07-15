<?php

namespace Database\Seeders;

use App\Models\Lit;
use App\Models\Patient;
use App\Models\Sejour;
use Illuminate\Database\Seeder;

class SejourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beds = Lit::query()->orderBy('id')->limit(3)->pluck('id');
        $patients = Patient::query()->pluck('id', 'nom');
        $today = today();

        $stays = [
            ['patient' => 'Amina El Idrissi', 'bed' => $beds[0], 'admission' => $today->copy()->subDays(4), 'discharge' => $today->copy()->addDays(5)],
            ['patient' => 'Youssef Benali', 'bed' => $beds[1], 'admission' => $today->copy()->subDays(12), 'discharge' => $today->copy()->subDays(6)],
            ['patient' => 'Salma Alaoui', 'bed' => $beds[2], 'admission' => $today->copy()->subDays(20), 'discharge' => $today->copy()->subDays(15)],
        ];

        foreach ($stays as $stay) {
            Sejour::query()->firstOrCreate(
                [
                    'id_patient' => $patients[$stay['patient']],
                    'id_lit' => $stay['bed'],
                    'date_admission' => $stay['admission']->toDateString(),
                ],
                ['date_de_sortie' => $stay['discharge']->toDateString()],
            );
        }
    }
}
