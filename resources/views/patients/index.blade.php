{{-- =====================================================================
    patients/index.blade.php
    Lists all patients with a search bar (filters by `nom`) and quick
    action buttons. Each row links to the patient detail view.
===================================================================== --}}
@extends('layouts.app')

@section('title', 'Patients')

@section('content')
{{-- ------------------------- Page header ------------------------- --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h2 class="h4 m-0 fw-bold text-brand-dark">Patients</h2>
        <p class="text-muted m-0" style="font-size:.88rem">
            {{ $patients->count() }} patient(s) registered in the system.
        </p>
    </div>
    <a href="{{ route('patients.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i> New Patient
    </a>
</div>

<x-card>
    @slot('actions')
        {{-- Search form posts GET to the same route --}}
        <form method="GET" action="{{ route('patients.index') }}" class="d-flex gap-2" role="search">
            <input type="search" name="search" class="form-control form-control-sm focus-brand"
                   placeholder="Search by name…"
                   value="{{ request('search') }}">
            <button class="btn btn-sm btn-outline-brand" type="submit">
                <i class="bi bi-search"></i>
            </button>
        </form>
    @endslot

    <x-table :headers="['#', 'Name', 'Address', 'Reservations', 'Stays', 'Status', 'Actions']">
        @foreach ($patients as $patient)
            @php
                $activeStay = $patient->sejours->first(
                    fn ($s) => $s->date_admission <= now() && $s->date_de_sortie >= now()
                );
                $status = $activeStay ? 'In stay' : 'Idle';
            @endphp
            <tr>
                <td class="text-muted">#{{ $patient->id }}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-brand-light text-brand-dark d-flex align-items-center justify-content-center"
                             style="width:34px;height:34px;font-size:.78rem;font-weight:600">
                            {{ strtoupper(substr($patient->nom, 0, 2)) }}
                        </div>
                        <a href="{{ route('patients.show', $patient->id) }}" class="text-decoration-none fw-semibold">
                            {{ $patient->nom }}
                        </a>
                    </div>
                </td>
                <td class="text-muted">{{ $patient->adresse ?: '—' }}</td>
                <td>{{ $patient->reservations()->count() }}</td>
                <td>{{ $patient->sejours()->count() }}</td>
                <td>
                    <span class="hb-badge {{ $activeStay ? 'hb-badge-in-progress' : 'hb-badge-available' }}">
                        {{ $status }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('patients.show', $patient->id) }}"
                       class="btn btn-sm btn-outline-brand" title="View">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('patients.edit', $patient->id) }}"
                       class="btn btn-sm btn-light" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-light text-danger" title="Delete"
                                onclick="return confirm('Delete this patient?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </x-table>
</x-card>
@endsection
