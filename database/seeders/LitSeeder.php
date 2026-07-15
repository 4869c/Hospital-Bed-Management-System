<?php

namespace Database\Seeders;

use App\Models\Lit;
use App\Models\Service;
use Illuminate\Database\Seeder;

class LitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = Service::pluck('id', 'nom');

        $beds = [
            'hopital_mere_enfant' => 140,
            'hopital_des_specialites' => 380,
        ];

        foreach ($beds as $nom => $count) {
            $lits = [];
            for ($i = 0; $i < $count; $i++) {
                $lits[] = [
                    'status' => 'available',
                    'id_service' => $services[$nom],
                ];
            }
            Lit::insert($lits);
        }
    }
}
