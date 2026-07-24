{{-- =====================================================================
    patients/form.blade.php
    Shared create/edit form for a patient. The $patient variable is either
    a fresh Patient (create) or an existing one (edit).
===================================================================== --}}
@extends('layouts.app')

@section('title', isset($patient->id) && $patient->id ? 'Edit Patient' : 'New Patient')

@php
    $isEdit = isset($patient->id) && $patient->id;
    $action = $isEdit ? route('patients.update', $patient->id) : route('patients.store');
    $method = $isEdit ? 'PUT' : 'POST';
@endphp

@section('content')
<div class="mb-3">
    <h2 class="h4 m-0 fw-bold text-brand-dark">{{ $isEdit ? 'Edit Patient' : 'New Patient' }}</h2>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <x-card :title="$isEdit ? 'Edit details' : 'Patient details'" icon="bi-person">
            @if (session('success'))
                <div class="alert alert-success mb-3">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ $action }}">
                @csrf @method($method)

                {{-- Name --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full name <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control focus-brand @error('nom') is-invalid @enderror"
                           value="{{ old('nom', $patient->nom) }}" required>
                    @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Address --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Address</label>
                    <input type="text" name="adresse" class="form-control focus-brand @error('adresse') is-invalid @enderror"
                           value="{{ old('adresse', $patient->adresse) }}">
                    @error('adresse')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Submit --}}
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-brand" type="submit">
                        <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Save changes' : 'Create patient' }}
                    </button>
                    <a href="{{ route('patients.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </x-card>
    </div>
</div>
@endsection
