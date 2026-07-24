{{-- =====================================================================
    stays/index.blade.php
    Lists all stays with patient, bed, admission date, discharge date and
    computed duration. Active stays are highlighted.
===================================================================== --}}
@extends('layouts.app')

@section('title', 'Stays')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h2 class="h4 m-0 fw-bold text-brand-dark">Stays</h2>
        <p class="text-muted m-0" style="font-size:.88rem">
            {{ $stays->count() }} stay(s) recorded.
        </p>
    </div>
    <a href="{{ route('stays.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i> New Stay
    </a>
</div>

<x-card title="All Stays" icon="bi-house-door">
    <x-table :headers="['Patient', 'Bed', 'Service', 'Admission', 'Discharge', 'Duration', 'Status', 'Actions']"
             :empty="'No stays found.'">
        @foreach ($stays as $stay)
            @php
                $duration = $stay->date_admission->diffInDays($stay->date_de_sortie);
                $isActive = $stay->date_admission <= now() && $stay->date_de_sortie >= now();
            @endphp
            <tr @if($isActive) class="table-light" @endif>
                <td>
                    <a href="{{ route('patients.show', $stay->patient->id) }}" class="text-decoration-none fw-semibold">
                        {{ $stay->patient->nom }}
                    </a>
                </td>
                <td>
                    <a href="{{ route('beds.show', $stay->lit->id) }}" class="text-decoration-none">
                        Bed #{{ $stay->lit->id }}
                    </a>
                </td>
                <td class="text-muted">{{ $stay->lit->service->nom ?? '—' }}</td>
                <td>{{ $stay->date_admission->format('d M Y') }}</td>
                <td>{{ $stay->date_de_sortie->format('d M Y') }}</td>
                <td>
                    <span class="badge rounded-pill bg-brand-light text-brand-dark">{{ $duration }} d</span>
                </td>
                <td>
                    <span class="hb-badge {{ $isActive ? 'hb-badge-in-progress' : 'hb-badge-available' }}">
                        {{ $isActive ? 'Active' : 'Past' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('stays.show', $stay->id) }}" class="btn btn-sm btn-outline-brand" title="View">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>
        @endforeach
    </x-table>
</x-card>
@endsection
