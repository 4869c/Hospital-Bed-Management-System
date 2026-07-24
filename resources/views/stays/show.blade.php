{{-- =====================================================================
    stays/show.blade.php
    Large information card for a single stay: a vertical timeline shows
    admission and discharge milestones along with patient/bed/service
    details and the stay's duration.
===================================================================== --}}
@extends('layouts.app')

@section('title', 'Stay #' . $stay->id)

@section('content')
@php
    $duration = $stay->date_admission->diffInDays($stay->date_de_sortie);
    $daysElapsed = today()->diffInDays($stay->date_admission);
    $progress = min(100, max(0, round(($daysElapsed / $duration) * 100)));
    $isActive = $stay->date_admission <= now() && $stay->date_de_sortie >= now();
@endphp

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0" style="font-size:.85rem">
        <li class="breadcrumb-item"><a href="{{ route('stays.index') }}" class="text-decoration-none">Stays</a></li>
        <li class="breadcrumb-item active">Stay #{{ $stay->id }}</li>
    </ol>
</nav>

<div class="row g-3">
    {{-- -------------------- Large summary card -------------------- --}}
    <div class="col-12 col-lg-7">
        <x-card :icon="'bi-house-door'">
            @slot('header')
                <div class="d-flex justify-content-between">
                    <span><i class="bi bi-house-door text-brand me-2"></i> Stay #{{ $stay->id }}</span>
                    <x-badge :status="$isActive ? 'in_progress' : 'completed'" :label="$isActive ? 'Active' : 'Completed'" />
                </div>
            @endslot

            {{-- Patient / Bed / Service grid --}}
            <div class="row g-3 text-center">
                <div class="col-md-3">
                    <div class="rounded-3 bg-brand-light d-flex align-items-center justify-content-center mx-auto mb-2"
                         style="width:54px;height:54px;color:var(--hb-brand-dark)">
                         <i class="bi bi-person" style="font-size:1.4rem"></i>
                    </div>
                    <div class="text-muted" style="font-size:.75rem">Patient</div>
                    <a href="{{ route('patients.show', $stay->patient->id) }}" class="text-decoration-none fw-semibold">
                        {{ $stay->patient->nom }}
                    </a>
                </div>
                <div class="col-md-3">
                    <div class="hb-bed hb-bed-{{ $stay->lit->status ?? 'occupied' }} d-flex align-items-center justify-content-center mx-auto mb-2"
                         style="width:54px;height:54px;padding:0">
                         <i class="bi bi-hospital" style="font-size:1.4rem"></i>
                    </div>
                    <div class="text-muted" style="font-size:.75rem">Bed</div>
                    <a href="{{ route('beds.show', $stay->lit->id) }}" class="text-decoration-none fw-semibold">
                        #{{ $stay->lit->id }}
                    </a>
                </div>
                <div class="col-md-3">
                    <div class="rounded-3 bg-brand-light d-flex align-items-center justify-content-center mx-auto mb-2"
                         style="width:54px;height:54px;color:var(--hb-brand-dark)">
                         <i class="bi bi-building" style="font-size:1.4rem"></i>
                    </div>
                    <div class="text-muted" style="font-size:.75rem">Service</div>
                    <div class="fw-semibold">{{ $stay->lit->service->nom ?? '—' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="rounded-3 bg-brand-light d-flex align-items-center justify-content-center mx-auto mb-2"
                         style="width:54px;height:54px;color:var(--hb-brand-dark)">
                         <i class="bi bi-clock-history" style="font-size:1.4rem"></i>
                    </div>
                    <div class="text-muted" style="font-size:.75rem">Duration</div>
                    <div class="fw-semibold">{{ $duration }} d</div>
                </div>
            </div>

            {{-- Progress --}}
            <div class="mt-4">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted" style="font-size:.82rem">{{ $stay->date_admission->format('d M Y') }}</span>
                    <span class="text-muted" style="font-size:.82rem">{{ $stay->date_de_sortie->format('d M Y') }}</span>
                </div>
                <div class="hb-progress"><div class="hb-progress-bar" style="width:{{ $progress }}%"></div></div>
                <div class="text-muted mt-1" style="font-size:.78rem">{{ $progress }}% of stay elapsed</div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('stays.edit', $stay->id) }}" class="btn btn-outline-brand">
                    <i class="bi bi-pencil me-1"></i> Edit stay
                </a>
                <form action="{{ route('stays.destroy', $stay->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-light text-danger"
                            onclick="return confirm('Delete this stay?')">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </x-card>
    </div>

    {{-- -------------------- Timeline -------------------- --}}
    <div class="col-12 col-lg-5">
        <x-card title="Timeline" icon="bi-clock-history">
            <div class="hb-timeline">
                {{-- Admission milestone --}}
                <div class="hb-timeline-item">
                    <div class="fw-semibold" style="font-size:.9rem">Admission</div>
                    <div class="text-muted" style="font-size:.82rem">
                        {{ $stay->date_admission->isoFormat('dddd, D MMM YYYY') }}
                    </div>
                </div>

                {{-- Current position (if active) --}}
                @if ($isActive)
                    <div class="hb-timeline-item">
                        <div class="fw-semibold" style="font-size:.9rem">Today</div>
                        <div class="text-muted" style="font-size:.82rem">
                            {{ today()->isoFormat('dddd, D MMM YYYY') }} · {{ $daysElapsed }} d elapsed
                        </div>
                    </div>
                @endif

                {{-- Discharge milestone --}}
                <div class="hb-timeline-item">
                    <div class="fw-semibold" style="font-size:.9rem">Discharge</div>
                    <div class="text-muted" style="font-size:.82rem">
                        {{ $stay->date_de_sortie->isoFormat('dddd, D MMM YYYY') }}
                    </div>
                </div>
            </div>
        </x-card>
    </div>
</div>
@endsection
