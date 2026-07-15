<?php

use App\Models\Lit;
use App\Models\Patient;
use App\Models\Reservation;
use App\Models\Sejour;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Carbon::setTestNow('2026-07-15');

    $this->service = Service::query()->create(['nom' => 'Cardiology']);
    $this->firstBed = Lit::query()->create(['status' => 'occupied', 'id_service' => $this->service->id]);
    $this->secondBed = Lit::query()->create(['status' => 'occupied', 'id_service' => $this->service->id]);
    $this->thirdBed = Lit::query()->create(['status' => 'available', 'id_service' => $this->service->id]);
    $this->firstPatient = Patient::query()->create(['nom' => 'Ada Lovelace', 'adresse' => '1 Main Street']);
    $this->secondPatient = Patient::query()->create(['nom' => 'Grace Hopper', 'adresse' => '2 Main Street']);
    $this->thirdPatient = Patient::query()->create(['nom' => 'Katherine Johnson', 'adresse' => '3 Main Street']);

    $this->reservation = Reservation::query()->create([
        'prevu' => '2026-07-10',
        'date_admission_prevue' => '2026-07-10',
        'date_sortie_prevue' => '2026-07-18',
        'statut' => 'confirmed',
        'id_patient' => $this->firstPatient->id,
        'id_lit' => $this->firstBed->id,
    ]);

    Sejour::query()->create(['date_admission' => '2026-07-10', 'date_de_sortie' => '2026-07-20', 'id_patient' => $this->firstPatient->id, 'id_lit' => $this->firstBed->id]);
    Sejour::query()->create(['date_admission' => '2026-07-09', 'date_de_sortie' => '2026-07-15', 'id_patient' => $this->secondPatient->id, 'id_lit' => $this->secondBed->id]);
    Sejour::query()->create(['date_admission' => '2026-07-01', 'date_de_sortie' => '2026-07-04', 'id_patient' => $this->thirdPatient->id, 'id_lit' => $this->thirdBed->id]);
});

test('the dashboard displays occupancy, length of stay, volume trends, and availability estimates', function (): void {
    $this->get('/dashboard')
        ->assertOk()
        ->assertSee('Cardiology')
        ->assertSee('66.67%')
        ->assertSee('6.3 days')
        ->assertSee('2026-07-10')
        ->assertSee('2026-07-06')
        ->assertSee('2026-07-18')
        ->assertSee('2026-07-16');
});

test('the application renders resource list and detail pages', function (): void {
    $this->get('/appointments')->assertOk()->assertSee('Appointments')->assertSee('confirmed');
    $this->get("/appointments/{$this->reservation->id}")->assertOk()->assertSee('Appointment Details')->assertSee('Ada Lovelace');

    $this->get('/beds')->assertOk()->assertSee('Beds')->assertSee('occupied');
    $this->get("/beds/{$this->firstBed->id}")->assertOk()->assertSee('Bed Details')->assertSee('Cardiology');

    $this->get('/stay')->assertOk()->assertSee('Stays')->assertSee('2026-07-10');
    $this->get('/stay/1')->assertOk()->assertSee('Stay Details')->assertSee('Ada Lovelace');

    $this->get('/patient')->assertOk()->assertSee('Patients')->assertSee('Ada Lovelace');
    $this->get("/patient/{$this->firstPatient->id}")->assertOk()->assertSee('Patient Details')->assertSee('1 Main Street');
});
