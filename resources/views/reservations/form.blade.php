{{-- =====================================================================
    reservations/form.blade.php
    Shared create/edit form for a reservation. Selects patient, bed, dates
    and status. The controller injects $reservation, $patients and $beds.
===================================================================== --}}
@extends('layouts.app')

@section('title', isset($reservation->id) && $reservation->id ? 'Edit Reservation' : 'New Reservation')

@php
    $isEdit = isset($reservation->id) && $reservation->id;
    $action = $isEdit ? route('reservations.update', $reservation->id) : route('reservations.store');
    $method = $isEdit ? 'PUT' : 'POST';
    $statuts = ['upcoming' => 'Upcoming', 'in_progress' => 'In progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
@endphp

@section('content')
<div class="mb-3">
    <h2 class="h4 m-0 fw-bold text-brand-dark">{{ $isEdit ? 'Edit Reservation' : 'New Reservation' }}</h2>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-8">
        <x-card :title="$isEdit ? 'Reservation details' : 'Reservation details'" icon="bi-calendar2-check">
            @if (session('success'))
                <div class="alert alert-success mb-3">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ $action }}">
                @csrf @method($method)

                <div class="row g-3">
                    {{-- Patient --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Patient <span class="text-danger">*</span></label>
                        <select name="id_patient" class="form-select focus-brand @error('id_patient') is-invalid @enderror">
                            @foreach ($patients as $pat)
                                <option value="{{ $pat->id }}"
                                    {{ old('id_patient', $reservation->id_patient) == $pat->id ? 'selected' : '' }}>
                                    {{ $pat->nom }} (ID #{{ $pat->id }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_patient')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Bed --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Bed <span class="text-danger">*</span></label>
                        <select name="id_lit" class="form-select focus-brand @error('id_lit') is-invalid @enderror">
                            @foreach ($beds as $bed)
                                <option value="{{ $bed->id }}"
                                    {{ old('id_lit', $reservation->id_lit) == $bed->id ? 'selected' : '' }}>
                                    Bed #{{ $bed->id }} — {{ $bed->status }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_lit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Expected admission --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Expected admission <span class="text-danger">*</span></label>
                        <input type="date" name="date_admission_prevue"
                               value="{{ old('date_admission_prevue', optional($reservation->date_admission_prevue)->format('Y-m-d')) }}"
                               class="form-control focus-brand @error('date_admission_prevue') is-invalid @enderror">
                        @error('date_admission_prevue')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Expected discharge --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Expected discharge <span class="text-danger">*</span></label>
                        <input type="date" name="date_sortie_prevue"
                               value="{{ old('date_sortie_prevue', optional($reservation->date_sortie_prevue)->format('Y-m-d')) }}"
                               class="form-control focus-brand @error('date_sortie_prevue') is-invalid @enderror">
                        @error('date_sortie_prevue')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Status --}}
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="statut" class="form-select focus-brand @error('statut') is-invalid @enderror">
                            @foreach ($statuts as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('statut', $reservation->statut) === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('statut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-brand" type="submit">
                        <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Save changes' : 'Create reservation' }}
                    </button>
                    <a href="{{ route('reservations.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </x-card>
    </div>

    {{-- Hints --}}
    <div class="col-12 col-lg-4">
        <x-card title="Notes" icon="bi-info-circle">
            <ul class="list-unstyled m-0 small text-muted">
                <li class="mb-2"><i class="bi bi-check2 text-brand me-1"></i> Expected discharge must be on or after the admission date.</li>
                <li class="mb-2"><i class="bi bi-check2 text-brand me-1"></i> A reservation becomes a stay once the patient is admitted.</li>
                <li class="mb-2"><i class="bi bi-check2 text-brand me-1"></i> Cancelling marks the record as cancelled — it remains in history.</li>
            </ul>
        </x-card>
    </div>
</div>
@endsection
