{{-- =====================================================================
    reservations/show.blade.php
    Detail page for one reservation. Shows patient + bed + dates + status
    and exposes Edit / Cancel actions.
===================================================================== --}}
@extends('layouts.app')

@section('title', 'Reservation #' . $reservation->id)

@section('content')
@php
    $isCancellable = in_array($reservation->statut, ['upcoming', 'in_progress']);
@endphp

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0" style="font-size:.85rem">
        <li class="breadcrumb-item"><a href="{{ route('reservations.index') }}" class="text-decoration-none">Reservations</a></li>
        <li class="breadcrumb-item active">Reservation #{{ $reservation->id }}</li>
    </ol>
</nav>

{{-- Header --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-3 bg-brand-light d-flex align-items-center justify-content-center"
             style="width:48px;height:48px;color:var(--hb-brand-dark)">
            <i class="bi bi-calendar2-check" style="font-size:1.3rem"></i>
        </div>
        <div>
            <h2 class="h4 m-0 fw-bold text-brand-dark">Reservation #{{ $reservation->id }}</h2>
            <div class="text-muted" style="font-size:.85rem">
                Registered on {{ optional($reservation->prevu)->format('d M Y') }}
            </div>
        </div>
    </div>
    <div>
        <x-badge :status="$reservation->statut" />
    </div>
</div>

<div class="row g-3">
    {{-- -------------------- Patient info -------------------- --}}
    <div class="col-12 col-lg-4">
        <x-card title="Patient" icon="bi-person">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle bg-brand text-white d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;font-weight:600">
                    {{ strtoupper(substr($reservation->patient->nom, 0, 2)) }}
                </div>
                <div>
                    <a href="{{ route('patients.show', $reservation->patient->id) }}" class="text-decoration-none fw-semibold">
                        {{ $reservation->patient->nom }}
                    </a>
                    <div class="text-muted" style="font-size:.82rem">Patient #{{ $reservation->patient->id }}</div>
                </div>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Address</span><span class="fw-semibold">{{ $reservation->patient->adresse ?: '—' }}</span>
                </li>
            </ul>
        </x-card>
    </div>

    {{-- -------------------- Bed info -------------------- --}}
    <div class="col-12 col-lg-4">
        <x-card title="Bed" icon="bi-hospital">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="hb-bed hb-bed-{{ $reservation->lit->status ?? 'available' }} d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;padding:0">
                    <i class="bi bi-hospital" style="font-size:1.2rem"></i>
                </div>
                <div>
                    <a href="{{ route('beds.show', $reservation->lit->id) }}" class="text-decoration-none fw-semibold">
                        Bed #{{ $reservation->lit->id }}
                    </a>
                    <div class="text-muted" style="font-size:.82rem">{{ $reservation->lit->service->nom ?? 'Unassigned' }}</div>
                </div>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Current status</span>
                    <x-badge :status="$reservation->lit->status ?? 'available'" />
                </li>
            </ul>
        </x-card>
    </div>

    {{-- -------------------- Dates & actions -------------------- --}}
    <div class="col-12 col-lg-4">
        <x-card title="Schedule" icon="bi-calendar3">
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Expected admission</span>
                    <span class="fw-semibold">{{ $reservation->date_admission_prevue->format('d M Y') }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Expected discharge</span>
                    <span class="fw-semibold">{{ $reservation->date_sortie_prevue->format('d M Y') }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Stay span</span>
                    <span class="badge rounded-pill bg-brand-light text-brand-dark">
                        {{ $reservation->date_admission_prevue->diffInDays($reservation->date_sortie_prevue) }} d
                    </span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                    <span class="text-muted">Status</span>
                    <x-badge :status="$reservation->statut" />
                </li>
            </ul>

            <div class="d-flex flex-column gap-2 mt-4">
                <a href="{{ route('reservations.edit', $reservation->id) }}" class="btn btn-outline-brand">
                    <i class="bi bi-pencil me-1"></i> Edit reservation
                </a>
                @if ($isCancellable)
                    <form action="{{ route('reservations.destroy', $reservation->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-light text-danger w-100"
                                onclick="return confirm('Cancel this reservation?')">
                            <i class="bi bi-x-circle me-1"></i> Cancel reservation
                        </button>
                    </form>
                @endif
                <a href="{{ route('reservations.index') }}" class="btn btn-light">Back to list</a>
            </div>
        </x-card>
    </div>
</div>
@endsection
