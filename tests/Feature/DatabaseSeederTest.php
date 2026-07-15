<?php

use App\Models\Lit;
use App\Models\Patient;
use App\Models\Reservation;
use App\Models\Sejour;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the database seeder creates linked example patients, appointments, and stays', function (): void {
    $this->seed(DatabaseSeeder::class);

    expect(Patient::query()->count())->toBe(4)
        ->and(Reservation::query()->count())->toBe(3)
        ->and(Sejour::query()->count())->toBe(3);

    $patient = Patient::query()->firstOrFail();
    $appointment = Reservation::query()->firstOrFail();
    $bed = Lit::query()->firstOrFail();
    $stay = Sejour::query()->firstOrFail();

    $this->get('/patient')->assertOk()->assertSee(route('patients.show', ['id' => $patient->id]), false);
    $this->get('/appointments')->assertOk()->assertSee(route('appointments.show', ['id' => $appointment->id]), false);
    $this->get('/beds')->assertOk()->assertSee(route('beds.show', ['id' => $bed->id]), false);
    $this->get('/stay')->assertOk()->assertSee(route('stays.show', ['id' => $stay->id]), false);
});
