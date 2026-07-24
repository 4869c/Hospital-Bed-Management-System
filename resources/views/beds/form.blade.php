{{-- =====================================================================
    beds/form.blade.php
    Shared create/edit form for a bed. The $bed variable is either a fresh
    Lit (create) or an existing Lit (edit). $services must be provided by
    the controller (BedController already injects it).
===================================================================== --}}
@extends('layouts.app')

@section('title', isset($bed->id) && $bed->id ? 'Edit Bed' : 'New Bed')

@php
    $isEdit = isset($bed->id) && $bed->id;
    $action = $isEdit ? route('beds.update', $bed->id) : route('beds.store');
    $method = $isEdit ? 'PUT' : 'POST';
@endphp

@section('content')
<div class="mb-3">
    <h2 class="h4 m-0 fw-bold text-brand-dark">{{ $isEdit ? 'Edit Bed' : 'New Bed' }}</h2>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <x-card :title="$isEdit ? 'Bed configuration' : 'Configure new bed'" icon="bi-hospital">
            @if (session('success'))
                <div class="alert alert-success mb-3">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ $action }}">
                @csrf @method($method)

                {{-- Status selector --}}
                <div class="mb-4" id="bedStatusSelector">
                    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                    <div class="row g-2">
                        @foreach (['available' => 'Available', 'occupied' => 'Occupied', 'cleaning' => 'Cleaning'] as $value => $label)
                            <div class="col-4">
                                <label class="hb-status-option d-flex flex-column align-items-center gap-2 p-3 rounded-3 position-relative"
                                       data-status="{{ $value }}"
                                       style="border:2px solid {{ old('status', $bed->status) === $value ? 'var(--hb-brand)' : '#e6edf4' }};cursor:pointer;transition:border-color .15s,background .15s,box-shadow .15s">
                                    <input type="radio" name="status" value="{{ $value }}" class="d-none"
                                           {{ old('status', $bed->status) === $value ? 'checked' : '' }}>
                                    <span class="hb-bed hb-bed-{{ $value }} d-inline-block mb-1" style="width:24px;height:24px;padding:0"></span>
                                    <span class="fw-semibold" style="font-size:.85rem">{{ $label }}</span>
                                    <i class="bi bi-check-circle-fill position-absolute top-0 end-0 m-2 hb-status-check"
                                       style="font-size:.9rem;color:var(--hb-brand);opacity:0;transition:opacity .15s"></i>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('status')<div class="text-danger mt-1" style="font-size:.82rem">{{ $message }}</div>@enderror
                </div>

                {{-- Service --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Service <span class="text-danger">*</span></label>
                    <select name="id_service" class="form-select focus-brand @error('id_service') is-invalid @enderror">
                        <option value="" disabled>Select a service…</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}"
                                {{ old('id_service', $bed->id_service) == $service->id ? 'selected' : '' }}>
                                {{ $service->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_service')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-brand" type="submit">
                        <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Save changes' : 'Create bed' }}
                    </button>
                    <a href="{{ route('beds.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </x-card>
    </div>
</div>

{{-- Visual feedback for status selection --}}
@push('scripts')
<script>
    (function () {
        var box = document.getElementById('bedStatusSelector');
        if (!box) { return; }
        var options = box.querySelectorAll('.hb-status-option');

        function refresh() {
            options.forEach(function (opt) {
                var radio   = opt.querySelector('input[type="radio"]');
                var check   = opt.querySelector('.hb-status-check');
                var checked = radio.checked;
                opt.style.borderColor = checked ? 'var(--hb-brand)' : '#e6edf4';
                opt.style.background  = checked ? 'var(--hb-brand-light)' : '#fff';
                opt.style.boxShadow   = checked ? '0 0 0 1px var(--hb-brand), var(--hb-shadow)' : 'none';
                if (check) { check.style.opacity = checked ? '1' : '0'; }
            });
        }

        options.forEach(function (opt) {
            var radio = opt.querySelector('input[type="radio"]');
            radio.addEventListener('change', refresh);
            opt.addEventListener('click', function () {
                radio.checked = true;
                radio.dispatchEvent(new Event('change'));
            });
        });

        refresh();
    })();
</script>
@endpush
@endsection
