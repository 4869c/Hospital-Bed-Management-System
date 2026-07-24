{{-- =====================================================================
    patients/show.blade.php
    Patient profile: info card, statistics, list of reservations with the
    ability to add/delete reservations, and list of stays with the ability
    to add/delete stays.
===================================================================== --}}
@extends('layouts.app')

@section('title', 'Patient · ' . $patient->nom)

@section('content')
@php
    $reservations = $patient->reservations;
    $stays        = $patient->sejours;
    $losAvg       = $stays->isNotEmpty()
        ? round($stays->avg(fn ($s) => $s->date_admission->diffInDays($s->date_de_sortie)), 1)
        : 0;
    $activeStay   = $stays->first(fn ($s) => $s->date_admission <= now() && $s->date_de_sortie >= now());
@endphp

{{-- ----------------------- Breadcrumb ----------------------- --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0" style="font-size:.85rem">
        <li class="breadcrumb-item"><a href="{{ route('patients.index') }}" class="text-decoration-none">Patients</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $patient->nom }}</li>
    </ol>
</nav>

<div class="row g-3">
    {{-- ======================= Patient info ======================= --}}
    <div class="col-12 col-lg-4">
        <x-card title="Patient Information" icon="bi-person">
            <div class="text-center mb-4">
                <div class="rounded-circle bg-brand text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width:84px;height:84px;font-size:1.6rem;font-weight:600">
                    {{ strtoupper(substr($patient->nom, 0, 2)) }}
                </div>
                <h3 class="h5 m-0 fw-bold">{{ $patient->nom }}</h3>
                <div class="mt-1">
                    @if ($activeStay)
                        <x-badge status="in_progress" label="Currently Admitted" />
                    @else
                        <x-badge status="available" label="Idle" />
                    @endif
                </div>
            </div>

            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Patient ID</span><span class="fw-semibold">#{{ $patient->id }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Address</span><span class="fw-semibold text-end">{{ $patient->adresse ?: '—' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Reservations</span><span class="fw-semibold">{{ $reservations->count() }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Total Stays</span><span class="fw-semibold">{{ $stays->count() }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Avg. LOS</span><span class="fw-semibold">{{ $losAvg }} d</span>
                </li>
            </ul>

            <div class="d-grid gap-2 mt-3">
                <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-outline-brand">
                    <i class="bi bi-pencil me-1"></i> Edit patient
                </a>
                <a href="{{ route('reservations.create') }}" class="btn btn-light">
                    <i class="bi bi-calendar2-plus me-1"></i> Add reservation
                </a>
                <a href="{{ route('stays.create') }}" class="btn btn-light">
                    <i class="bi bi-house-add me-1"></i> Add stay
                </a>
            </div>
        </x-card>
    </div>

    {{-- ======================= Statistics & lists ======================= --}}
    <div class="col-12 col-lg-8">
        {{-- ---------------------- Stats ---------------------- --}}
        <div class="row g-3 mb-1">
            <div class="col-6 col-md-3">
                <x-stat-card label="Reservations" value="{{ $reservations->count() }}"
                             icon="bi-calendar2-check" color="var(--hb-brand)" />
            </div>
            <div class="col-6 col-md-3">
                <x-stat-card label="Stays" value="{{ $stays->count() }}"
                             icon="bi-house-door" color="#16a34a" />
            </div>
            <div class="col-6 col-md-3">
                <x-stat-card label="Avg. LOS" value="{{ $losAvg }} d"
                             icon="bi-clock-history" color="#d97706" />
            </div>
            <div class="col-6 col-md-3">
                <x-stat-card label="Active Stay" value="{{ $activeStay ? 'Yes' : 'No' }}"
                             icon="bi-heart-pulse" color="{{ $activeStay ? '#dc2626' : '#9ca3af' }}" />
            </div>
        </div>

        {{-- ---------------------- Reservations ---------------------- --}}
        <div class="mt-3">
            <x-card title="Reservations" icon="bi-calendar2-check">
                @slot('actions')
                    @if ($reservations->count() > 0)
                        <span class="badge bg-brand-light text-brand-dark">{{ $reservations->count() }}</span>
                    @endif
                @endslot

                <x-table :headers="['Bed', 'Admission', 'Discharge', 'Status', 'Actions']">
                    @foreach ($reservations as $reservation)
                        <tr>
                            <td>Bed #{{ $reservation->lit->id ?? '—' }}</td>
                            <td>{{ optional($reservation->date_admission_prevue)->format('d M Y') }}</td>
                            <td>{{ optional($reservation->date_sortie_prevue)->format('d M Y') }}</td>
                            <td><x-badge :status="$reservation->statut" /></td>
                            <td>
                                <a href="{{ route('reservations.show', $reservation->id) }}"
                                   class="btn btn-sm btn-outline-brand" title="View"><i class="bi bi-eye"></i></a>
                                <form action="{{ route('reservations.destroy', $reservation->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" title="Delete"
                                            onclick="return confirm('Delete this reservation?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            </x-card>
        </div>

        {{-- ---------------------- Stays ---------------------- --}}
        <div class="mt-3">
            <x-card title="Stays" icon="bi-house-door">
                @slot('actions')
                    @if ($stays->count() > 0)
                        <span class="badge bg-brand-light text-brand-dark">{{ $stays->count() }}</span>
                    @endif
                @endslot

                <x-table :headers="['Bed', 'Admission', 'Discharge', 'Duration', 'Actions']">
                    @foreach ($stays as $stay)
                        @php $duration = $stay->date_admission->diffInDays($stay->date_de_sortie); @endphp
                        <tr>
                            <td>Bed #{{ $stay->lit->id ?? '—' }}</td>
                            <td>{{ $stay->date_admission->format('d M Y') }}</td>
                            <td>{{ $stay->date_de_sortie->format('d M Y') }}</td>
                            <td>
                                <span class="badge rounded-pill bg-brand-light text-brand-dark">{{ $duration }} d</span>
                            </td>
                            <td>
                                <a href="{{ route('stays.show', $stay->id) }}"
                                   class="btn btn-sm btn-outline-brand" title="View"><i class="bi bi-eye"></i></a>
                                <form action="{{ route('stays.destroy', $stay->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" title="Delete"
                                            onclick="return confirm('Delete this stay?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            </x-card>
        </div>
    </div>
</div>
@endsection
