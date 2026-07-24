{{-- =====================================================================
    beds/show.blade.php
    Detailed view for a single bed: status & service info, the active
    reservation and active stay summary, plus a timeline of the bed's
    full reservation and stay history.
===================================================================== --}}
@extends('layouts.app')

@section('title', 'Bed #' . $bed->id)

@section('content')
@php
    $reservations = $bed->reservations->sortByDesc('date_admission_prevue');
    $stays        = $bed->sejours->sortByDesc('date_admission');
    $activeStay   = $stays->first(fn ($s) => $s->date_admission <= now() && $s->date_de_sortie >= now());
    $activeResv   = $reservations->first(fn ($r) => $r->statut === 'in_progress');
@endphp

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0" style="font-size:.85rem">
        <li class="breadcrumb-item"><a href="{{ route('beds.index') }}" class="text-decoration-none">Beds</a></li>
        <li class="breadcrumb-item active">Bed #{{ $bed->id }}</li>
    </ol>
</nav>

<div class="row g-3">
    {{-- ===================== Summary card ===================== --}}
    <div class="col-12 col-lg-4">
        <div class="hb-bed hb-bed-{{ $bed->status }} mb-3">
            <div class="opacity-75" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.05em">Bed Number</div>
            <div class="fw-bold" style="font-size:2.4rem">#{{ $bed->id }}</div>
            <div class="mt-2">
                <span class="badge rounded-pill bg-light text-dark" style="font-size:.8rem">
                    <i class="bi @switch($bed->status) @case('available') bi-check-circle @break @case('occupied') bi-x-circle @break @case('cleaning') bi-brush @break @endswitch me-1"></i>
                    {{ ucfirst($bed->status) }}
                </span>
            </div>
        </div>

        <x-card title="Service" icon="bi-buildings">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-brand-light d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;color:var(--hb-brand-dark)">
                     <i class="bi bi-building" style="font-size:1.3rem"></i>
                </div>
                <div>
                    <div class="fw-semibold">{{ $bed->service->nom ?? 'Unassigned' }}</div>
                    <div class="text-muted" style="font-size:.82rem">Service ID #{{ $bed->service->id ?? '—' }}</div>
                </div>
            </div>
        </x-card>

        <div class="mt-3">
            <x-card title="Quick actions">
                <a href="{{ route('beds.edit', $bed->id) }}" class="btn btn-outline-brand w-100 mb-2">
                    <i class="bi bi-pencil me-1"></i> Modify status / service
                </a>
                <form action="{{ route('beds.destroy', $bed->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-light text-danger w-100"
                            onclick="return confirm('Delete this bed?')">
                        <i class="bi bi-trash me-1"></i> Delete bed
                    </button>
                </form>
            </x-card>
        </div>
    </div>

    {{-- ===================== Current usage ===================== --}}
    <div class="col-12 col-lg-4">
        <x-card title="Current Stay" icon="bi-house-door">
            @if ($activeStay)
                @php $daysLeft = today()->diffInDays($activeStay->date_de_sortie); @endphp
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="rounded-circle bg-brand-light text-brand-dark d-flex align-items-center justify-content-center"
                         style="width:34px;height:34px;font-size:.78rem;font-weight:600">
                        {{ strtoupper(substr($activeStay->patient->nom, 0, 2)) }}
                    </div>
                    <a href="{{ route('patients.show', $activeStay->patient->id) }}" class="text-decoration-none fw-semibold">
                        {{ $activeStay->patient->nom }}
                    </a>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Admission</span>
                        <span class="fw-semibold">{{ $activeStay->date_admission->format('d M Y') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Discharge</span>
                        <span class="fw-semibold">{{ $activeStay->date_de_sortie->format('d M Y') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span class="text-muted">Days left</span>
                        <span class="fw-semibold">{{ $daysLeft }} d</span>
                    </li>
                </ul>
                <a href="{{ route('stays.show', $activeStay->id) }}" class="btn btn-sm btn-outline-brand mt-3">
                    View stay <i class="bi bi-arrow-right ms-1"></i>
                </a>
            @else
                <div class="text-center text-muted py-4">
                    <i class="bi bi-house-check d-block mb-2" style="font-size:1.8rem"></i>
                    No active stay for this bed.
                </div>
            @endif
        </x-card>

        <div class="mt-3">
            <x-card title="Active Reservation" icon="bi-calendar2-check">
                @if ($activeResv)
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <a href="{{ route('patients.show', $activeResv->patient->id) }}" class="text-decoration-none fw-semibold">
                            {{ $activeResv->patient->nom }}
                        </a>
                        <x-badge status="in_progress" />
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Expected admission</span>
                            <span class="fw-semibold">{{ $activeResv->date_admission_prevue->format('d M Y') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Expected discharge</span>
                            <span class="fw-semibold">{{ $activeResv->date_sortie_prevue->format('d M Y') }}</span>
                        </li>
                    </ul>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-calendar2-x d-block mb-2" style="font-size:1.8rem"></i>
                        No active reservations.
                    </div>
                @endif
            </x-card>
        </div>
    </div>

    {{-- ===================== History timeline ===================== --}}
    <div class="col-12 col-lg-4">
        <x-card title="History" icon="bi-clock-history">
            @if ($stays->isEmpty() && $reservations->isEmpty())
                <div class="text-center text-muted py-4">
                    <i class="bi bi-clock-history d-block mb-2" style="font-size:1.8rem"></i>
                    No activity recorded yet.
                </div>
            @else
                <div class="hb-timeline">
                    @foreach ($stays as $stay)
                        <div class="hb-timeline-item">
                            <div class="fw-semibold" style="font-size:.88rem">Stay · {{ $stay->patient->nom }}</div>
                            <div class="text-muted" style="font-size:.78rem">
                                {{ $stay->date_admission->format('d M Y') }} → {{ $stay->date_de_sortie->format('d M Y') }}
                                <span class="badge rounded-pill bg-brand-light text-brand-dark ms-1">{{ $stay->date_admission->diffInDays($stay->date_de_sortie) }} d</span>
                            </div>
                        </div>
                    @endforeach
                    @foreach ($reservations as $reservation)
                        <div class="hb-timeline-item">
                            <div class="fw-semibold" style="font-size:.88rem">
                                Reservation · {{ $reservation->patient->nom }}
                                <x-badge :status="$reservation->statut" />
                            </div>
                            <div class="text-muted" style="font-size:.78rem">
                                Expected {{ $reservation->date_admission_prevue->format('d M Y') }} → {{ $reservation->date_sortie_prevue->format('d M Y') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>
    </div>
</div>
@endsection
