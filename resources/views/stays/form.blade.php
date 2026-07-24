{{-- =====================================================================
    stays/form.blade.php
    Shared create/edit form for a stay. Selects patient, bed, admission
    and discharge dates. The controller injects $stay, $patients and $beds.
===================================================================== --}}
@extends('layouts.app')

@section('title', isset($stay->id) && $stay->id ? 'Edit Stay' : 'New Stay')

@php
    $isEdit = isset($stay->id) && $stay->id;
    $action = $isEdit ? route('stays.update', $stay->id) : route('stays.store');
    $method = $isEdit ? 'PUT' : 'POST';
@endphp

@section('content')
<div class="mb-3">
    <h2 class="h4 m-0 fw-bold text-brand-dark">{{ $isEdit ? 'Edit Stay' : 'New Stay' }}</h2>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-8">
        <x-card :title="$isEdit ? 'Stay details' : 'Stay details'" icon="bi-house-door">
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
                                    {{ old('id_patient', $stay->id_patient) == $pat->id ? 'selected' : '' }}>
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
                                    {{ old('id_lit', $stay->id_lit) == $bed->id ? 'selected' : '' }}>
                                    Bed #{{ $bed->id }} — {{ $bed->status }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_lit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Admission --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Admission date <span class="text-danger">*</span></label>
                        <input type="date" name="date_admission"
                               value="{{ old('date_admission', optional($stay->date_admission)->format('Y-m-d')) }}"
                               class="form-control focus-brand @error('date_admission') is-invalid @enderror">
                        @error('date_admission')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Discharge --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Discharge date <span class="text-danger">*</span></label>
                        <input type="date" name="date_de_sortie"
                               value="{{ old('date_de_sortie', optional($stay->date_de_sortie)->format('Y-m-d')) }}"
                               class="form-control focus-brand @error('date_de_sortie') is-invalid @enderror">
                        @error('date_de_sortie')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-brand" type="submit">
                        <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Save changes' : 'Create stay' }}
                    </button>
                    <a href="{{ route('stays.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </x-card>
    </div>

    <div class="col-12 col-lg-4">
        <x-card title="Notes" icon="bi-info-circle">
            <ul class="list-unstyled m-0 small text-muted">
                <li class="mb-2"><i class="bi bi-check2 text-brand me-1"></i> Discharge date must be on or after admission.</li>
                <li class="mb-2"><i class="bi bi-check2 text-brand me-1"></i> Stays don't have a status field — it is derived from the dates.</li>
                <li class="mb-2"><i class="bi bi-check2 text-brand me-1"></i> A stay with bed dates overlapping an existing stay will not auto-link to a reservation.</li>
            </ul>
        </x-card>
    </div>
</div>
@endsection
