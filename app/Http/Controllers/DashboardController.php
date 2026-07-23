<?php

namespace App\Http\Controllers;

use App\Models\Lit;
use App\Models\Reservation;
use App\Models\Sejour;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = today();
        $stays = Sejour::query()->with(['lit.service', 'patient'])->get();
        $activeStays = $stays->filter(fn (Sejour $stay): bool => $stay->date_admission->lte($today) && $stay->date_de_sortie->gte($today));
        $serviceAverageLos = $this->serviceAverageLengthOfStay($stays);
        $globalAverageLos = $this->averageLengthOfStay($stays);

        $allBeds = Lit::query()->count();
        $occupiedBeds = Lit::query()->where('status', 'occupied')->count();
        $availableBeds = Lit::query()->where('status', 'available')->count();

        return view('dashboard', [
            'occupancyRate' => $allBeds > 0 ? round(($occupiedBeds / $allBeds) * 100, 1) : 0,
            'averageLOS' => $globalAverageLos,
            'availableBeds' => $availableBeds,
            'occupiedBeds' => $occupiedBeds,
            'todayAdmissions' => Sejour::query()->whereDate('date_admission', $today)->count(),
            'upcomingReservations' => Reservation::query()->where('statut', 'upcoming')->count(),
            'occupancyByService' => $this->occupancyByService($activeStays),
            'bedAvailability' => $this->bedAvailability($activeStays, $serviceAverageLos, $globalAverageLos, $today),
            'recentReservations' => Reservation::query()->with(['patient', 'lit'])->latest('id')->take(5)->get(),
            'currentStays' => $stays->filter(fn (Sejour $stay): bool => $stay->date_admission->lte($today) && $stay->date_de_sortie->gte($today)),
        ]);
    }

    private function occupancyByService(Collection $activeStays): Collection
    {
        $activeBedIds = $activeStays->pluck('id_lit')->unique();

        return Service::query()->with('lits')->get()->map(function (Service $service) use ($activeBedIds): array {
            $totalBeds = $service->lits->count();
            $occupiedBeds = $service->lits->pluck('id')->intersect($activeBedIds)->count();

            return [
                'service_id' => $service->id,
                'service' => $service->nom,
                'occupied_beds' => $occupiedBeds,
                'total_beds' => $totalBeds,
                'rate' => $totalBeds === 0 ? 0 : round(($occupiedBeds / $totalBeds) * 100, 2),
            ];
        });
    }

    private function averageLengthOfStay(Collection $stays): float
    {
        return round($stays->avg(fn (Sejour $stay): int => $stay->date_admission->diffInDays($stay->date_de_sortie)) ?? 0, 1);
    }

    private function serviceAverageLengthOfStay(Collection $stays): Collection
    {
        return $stays->filter(fn (Sejour $stay): bool => $stay->lit?->service !== null)
            ->groupBy(fn (Sejour $stay): int => $stay->lit->id_service)
            ->map(fn (Collection $serviceStays): float => $this->averageLengthOfStay($serviceStays));
    }

    private function bedAvailability(Collection $activeStays, Collection $serviceAverageLos, float $globalAverageLos, Carbon $today): Collection
    {
        $activeStaysByBed = $activeStays->keyBy('id_lit');
        $expectedDischarges = Reservation::query()
            ->whereIn('id_lit', $activeStaysByBed->keys())
            ->whereDate('date_admission_prevue', '<=', $today)
            ->whereDate('date_sortie_prevue', '>=', $today)
            ->orderByDesc('date_sortie_prevue')
            ->get()
            ->groupBy(fn (Reservation $reservation): string => "{$reservation->id_lit}:{$reservation->id_patient}")
            ->map->first();

        return Lit::query()->with('service')->get()->map(function (Lit $bed) use ($activeStaysByBed, $expectedDischarges, $serviceAverageLos, $globalAverageLos, $today): array {
            $stay = $activeStaysByBed->get($bed->id);

            if ($stay === null) {
                return ['bed_id' => $bed->id, 'service' => $bed->service->nom, 'available_on' => $today->toDateString()];
            }

            $expectedDischarge = $expectedDischarges->get("{$bed->id}:{$stay->id_patient}");
            $averageLos = $serviceAverageLos->get($bed->id_service, $globalAverageLos);
            $availableOn = $expectedDischarge?->date_sortie_prevue
                ?? $stay->date_admission->copy()->addDays((int) ceil($averageLos));

            return ['bed_id' => $bed->id, 'service' => $bed->service->nom, 'available_on' => $availableOn->toDateString()];
        });
    }
}
