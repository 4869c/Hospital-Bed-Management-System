{{-- =====================================================================
    dashboard.blade.php
    Hospital activity overview: KPI cards, estimated bed availability chart,
    occupancy-by-service breakdown, recent reservations table and current
    stays table. All data comes from DashboardController.
===================================================================== --}}
@extends('layouts.app')

@section('title', 'Dashboard')

{{-- ============================= KPI cards ============================= --}}
@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h2 class="h4 m-0 fw-bold text-brand-dark">Hospital Activity Overview</h2>
        <p class="text-muted m-0" style="font-size:.88rem">
            Real-time monitoring of beds, stays and reservations.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reservations.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg me-1"></i> New Reservation
        </a>
    </div>
</div>

{{-- ----------------------- Top KPI grid ----------------------- --}}
<div class="row g-3">
    {{-- Occupancy rate --}}
    <div class="col-12 col-sm-6 col-xl-2">
        @php $occColor = $occupancyRate >= 90 ? '#dc2626' : ($occupancyRate >= 70 ? '#d97706' : 'var(--hb-brand)'); @endphp
        <x-stat-card label="Occupancy Rate" value="{{ $occupancyRate }}%"
                     icon="bi-pie-chart" color="{{ $occColor }}"
                     hint="{{ $occupiedBeds }} / {{ $availableBeds + $occupiedBeds }} beds in use">
            <x-slot name="trend">
                <div class="hb-progress"><div class="hb-progress-bar" style="width:{{ min(100, $occupancyRate) }}%;background:{{ $occColor }}"></div></div>
            </x-slot>
        </x-stat-card>
    </div>

    {{-- Average LOS --}}
    <div class="col-12 col-sm-6 col-xl-2">
        <x-stat-card label="Average LOS" value="{{ $averageLOS }} days"
                     icon="bi-clock-history" color="#5d7d9f"
                     hint="Length of stay across services" />
    </div>

    {{-- Available beds --}}
    <div class="col-12 col-sm-6 col-xl-2">
        <x-stat-card label="Available Beds" value="{{ $availableBeds }}"
                     icon="bi-hospital" color="#16a34a"
                     hint="Ready for admission" />
    </div>

    {{-- Occupied beds --}}
    <div class="col-12 col-sm-6 col-xl-2">
        <x-stat-card label="Occupied Beds" value="{{ $occupiedBeds }}"
                     icon="bi-house-check" color="#dc2626"
                     hint="Currently in active stays" />
    </div>

    {{-- Today's admissions --}}
    <div class="col-12 col-sm-6 col-xl-2">
        <x-stat-card label="Today's Admissions" value="{{ $todayAdmissions }}"
                     icon="bi-door-open" color="#d97706"
                     hint="Patients admitted today" />
    </div>

    {{-- Upcoming reservations --}}
    <div class="col-12 col-sm-6 col-xl-2">
        <x-stat-card label="Upcoming Reservations" value="{{ $upcomingReservations }}"
                     icon="bi-calendar2-week" color="var(--hb-brand)"
                     hint="Scheduled, not yet admitted" />
    </div>
</div>

{{-- ----------------------- Charts row ----------------------- --}}
<div class="row g-3 mt-1">
    {{-- Estimated bed availability --}}
    <div class="col-12 col-lg-7">
        <x-chart-card title="Estimated Bed Availability" icon="bi-graph-up-arrow">
            <x-slot name="chart">
                @php
                    $availability = collect($bedAvailability);
                @endphp
                @if ($availability->isEmpty())
                    <div class="text-center text-muted py-4">No beds registered yet.</div>
                @else
                    <div style="max-height:340px;overflow-y:auto">
                        @foreach ($availability as $row)
                            @php
                                $availableOn = \Carbon\Carbon::parse($row['available_on']);
                                $days = $availableOn->startOfDay()->diffInDays(today());
                                $isToday = $days === 0;
                            @endphp
                            <div class="d-flex align-items-center gap-3 py-2 border-bottom" style="border-color:#f1f3f7 !important">
                                <div class="rounded-3 d-flex align-items-center justify-content-center"
                                     style="width:34px;height:34px;background:var(--hb-brand-light);color:var(--hb-brand-dark)">
                                    <i class="bi bi-hospital"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold" style="font-size:.88rem">Bed #{{ $row['bed_id'] }}</div>
                                    <div class="text-muted" style="font-size:.75rem">{{ $row['service'] }}</div>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill {{ $isToday ? 'bg-success-subtle text-success' : 'bg-brand-light text-brand-dark' }}"
                                          style="font-size:.72rem;">
                                        {{ $isToday ? 'Available now' : "in {$days} day(s)" }}
                                    </span>
                                    <div class="text-muted mt-1" style="font-size:.72rem">
                                        {{ $availableOn->format('d M Y') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-slot>
        </x-chart-card>
    </div>

    {{-- Occupancy by service --}}
    <div class="col-12 col-lg-5">
        <x-chart-card title="Occupancy by Service" icon="bi-bar-chart-line">
            <x-slot name="chart">
                @if (empty($occupancyByService) || (is_countable($occupancyByService) && count($occupancyByService) === 0))
                    <div class="text-center text-muted py-4">No services registered yet.</div>
                @else
                    @foreach ($occupancyByService as $row)
                        @php
                            $rate = (float) $row['rate'];
                            $barColor = $rate >= 90 ? '#dc2626' : ($rate >= 70 ? '#d97706' : 'var(--hb-brand)');
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold" style="font-size:.85rem">{{ $row['service'] }}</span>
                                <span class="text-muted" style="font-size:.78rem">
                                    {{ $row['occupied_beds'] }}/{{ $row['total_beds'] }} ({{ $rate }}%)
                                </span>
                            </div>
                            <div class="hb-progress">
                                <div class="hb-progress-bar" style="width:{{ min(100, $rate) }}%;background:{{ $barColor }}"></div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </x-slot>
        </x-chart-card>
    </div>
</div>

{{-- ----------------------- Tables row ----------------------- --}}
<div class="row g-3 mt-1">
    {{-- Recent reservations --}}
    <div class="col-12 col-lg-7">
        <x-card title="Recent Reservations" icon="bi-calendar2-check">
            @slot('actions')
                <a href="{{ route('reservations.index') }}" class="btn btn-sm btn-outline-brand">View all</a>
            @endslot

            <x-table :headers="['Patient', 'Bed', 'Admission', 'Discharge', 'Status']">
                @foreach ($recentReservations as $res)
                    <tr>
                        <td>
                            <a href="{{ route('patients.show', $res->patient->id) }}" class="text-decoration-none fw-semibold">
                                {{ $res->patient->nom }}
                            </a>
                        </td>
                        <td>Bed #{{ $res->lit->id }}</td>
                        <td>{{ optional($res->date_admission_prevue)->format('d M Y') }}</td>
                        <td>{{ optional($res->date_sortie_prevue)->format('d M Y') }}</td>
                        <td><x-badge :status="$res->statut" /></td>
                    </tr>
                @endforeach
            </x-table>
        </x-card>
    </div>

    {{-- Current stays --}}
    <div class="col-12 col-lg-5">
        <x-card title="Current Stays" icon="bi-house-door">
            @slot('actions')
                <a href="{{ route('stays.index') }}" class="btn btn-sm btn-outline-brand">View all</a>
            @endslot

            <x-table :headers="['Patient', 'Bed', 'Ended', 'Span']">
                @foreach ($currentStays as $stay)
                    <tr>
                        <td>
                            <a href="{{ route('patients.show', $stay->patient->id) }}" class="text-decoration-none fw-semibold">
                                {{ $stay->patient->nom }}
                            </a>
                        </td>
                        <td>Bed #{{ $stay->lit->id }}</td>
                        <td>{{ optional($stay->date_de_sortie)->format('d M Y') }}</td>
                        <td>
                            <span class="badge rounded-pill bg-brand-light text-brand-dark" style="font-size:.75rem">
                                {{ $stay->date_admission->diffInDays($stay->date_de_sortie) }} d
                            </span>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        </x-card>
    </div>
</div>
@endsection
