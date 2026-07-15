<?php

namespace Database\Seeders;

use App\Models\Lit;
use App\Models\Patient;
use App\Models\Reservation;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beds = Lit::query()->orderBy('id')->limit(3)->pluck('id');
        $patients = Patient::query()->pluck('id', 'nom');
        $today = today();

        $appointments = [
            ['patient' => 'Amina El Idrissi', 'bed' => $beds[0], 'admission' => $today->copy()->subDays(4), 'discharge' => $today->copy()->addDays(3), 'statut' => 'confirmed'],
            ['patient' => 'Youssef Benali', 'bed' => $beds[1], 'admission' => $today->copy()->addDays(2), 'discharge' => $today->copy()->addDays(7), 'statut' => 'scheduled'],
            ['patient' => 'Salma Alaoui', 'bed' => $beds[2], 'admission' => $today->copy()->addDays(5), 'discharge' => $today->copy()->addDays(9), 'statut' => 'scheduled'],
        ];

        foreach ($appointments as $appointment) {
            Reservation::query()->firstOrCreate(
                [
                    'id_patient' => $patients[$appointment['patient']],
                    'id_lit' => $appointment['bed'],
                    'date_admission_prevue' => $appointment['admission']->toDateString(),
                ],
                [
                    'prevu' => $appointment['admission']->toDateString(),
                    'date_sortie_prevue' => $appointment['discharge']->toDateString(),
                    'statut' => $appointment['statut'],
                ],
            );
        }
    }
}
