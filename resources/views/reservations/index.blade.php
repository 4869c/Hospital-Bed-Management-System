{{-- =====================================================================
    reservations/index.blade.php
    Lists all reservations. Each row exposes Patient, Bed, planned
    admission, planned discharge and a colored status badge.
===================================================================== --}}
@extends('layouts.app')

@section('title', 'Reservations')

@php
    // Optional client-side status filter (GET ?status=upcoming)
    $statusFilter = request('status');
    $filtered = $statusFilter
        ? $reservations->filter(fn ($r) => $r->statut === $statusFilter)
        : $reservations;
@endphp

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h2 class="h4 m-0 fw-bold text-brand-dark">Reservations</h2>
        <p class="text-muted m-0" style="font-size:.88rem">
            {{ $filtered->count() }} reservation(s) shown
            @if($statusFilter)· filtered by "{{ ucfirst(str_replace('_',' ',$statusFilter)) }}"@endif.
        </p>
    </div>
    <div class="d-flex gap-2">
        @if ($statusFilter)
            <a href="{{ route('reservations.index') }}" class="btn btn-light">Clear filter</a>
        @endif
        <a href="{{ route('reservations.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg me-1"></i> New Reservation
        </a>
    </div>
</div>

{{-- Status filter pills --}}
<div class="d-flex flex-wrap gap-2 mb-3">
    @foreach (['upcoming' => 'Upcoming', 'in_progress' => 'In progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
        <a href="{{ route('reservations.index') }}?status={{ $value }}"
           class="btn btn-sm {{ $statusFilter === $value ? 'btn-brand' : 'btn-light border' }}">
            <x-badge :status="$value" :label="$label" />
        </a>
    @endforeach
</div>

<x-card title="All Reservations" icon="bi-calendar2-check">
    <x-table :headers="['Patient', 'Bed', 'Admission', 'Discharge', 'Status', 'Actions']"
             :empty="'No reservations found.'">
        @foreach ($filtered as $reservation)
            <tr>
                <td>
                    <a href="{{ route('patients.show', $reservation->patient->id) }}" class="text-decoration-none fw-semibold">
                        {{ $reservation->patient->nom }}
                    </a>
                </td>
                <td>
                    <a href="{{ route('beds.show', $reservation->lit->id) }}" class="text-decoration-none">
                        Bed #{{ $reservation->lit->id }}
                    </a>
                </td>
                <td>{{ $reservation->date_admission_prevue->format('d M Y') }}</td>
                <td>{{ $reservation->date_sortie_prevue->format('d M Y') }}</td>
                <td><x-badge :status="$reservation->statut" /></td>
                <td>
                    <a href="{{ route('reservations.show', $reservation->id) }}"
                       class="btn btn-sm btn-outline-brand" title="View"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('reservations.edit', $reservation->id) }}"
                       class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                </td>
            </tr>
        @endforeach
    </x-table>
</x-card>
@endsection
