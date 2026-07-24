{{-- =====================================================================
    beds/index.blade.php
    Grid view of all beds. Each bed is rendered as a colored gradient card:
    green = available, red = occupied, orange = cleaning. Clicking opens
    the bed detail view. Allows updating status inline via the bed form.
===================================================================== --}}
@extends('layouts.app')

@section('title', 'Beds')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h2 class="h4 m-0 fw-bold text-brand-dark">Beds</h2>
        <p class="text-muted m-0" style="font-size:.88rem">
            {{ $beds->count() }} beds across all services.
        </p>
    </div>
    <a href="{{ route('beds.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i> New Bed
    </a>
</div>

{{-- Legend --}}
<div class="d-flex flex-wrap gap-3 mb-3">
    <span class="d-flex align-items-center gap-2"><span class="hb-bed hb-bed-available d-inline-block" style="width:16px;height:16px;padding:0"></span> Available</span>
    <span class="d-flex align-items-center gap-2"><span class="hb-bed hb-bed-occupied  d-inline-block" style="width:16px;height:16px;padding:0"></span> Occupied</span>
    <span class="d-flex align-items-center gap-2"><span class="hb-bed hb-bed-cleaning  d-inline-block" style="width:16px;height:16px;padding:0"></span> Cleaning</span>
</div>

{{-- Beds grid --}}
<div class="row g-3">
    @forelse ($beds as $bed)
        <div class="col-12 col-sm-6 col-md-4 col-xl-3">
            <a href="{{ route('beds.show', $bed->id) }}" class="hb-bed hb-bed-{{ $bed->status }} text-decoration-none text-reset d-block">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="opacity-75" style="font-size:.72rem;letter-spacing:.05em;text-transform:uppercase">Bed</div>
                        <div class="fw-bold" style="font-size:1.5rem">#{{ $bed->id }}</div>
                    </div>
                    <i class="bi @switch($bed->status)
                        @case('available') bi-check-circle @break
                        @case('occupied') bi-x-circle @break
                        @case('cleaning') bi-brush @break
                        @default bi-circle @endswitch" style="font-size:1.4rem"></i>
                </div>

                <div class="mt-3">
                    <div class="opacity-75" style="font-size:.75rem">Service</div>
                    <div class="fw-semibold">{{ $bed->service->nom ?? '—' }}</div>
                </div>

                <div class="mt-2">
                    <div class="opacity-75" style="font-size:.75rem">Status</div>
                    <div class="fw-semibold text-uppercase" style="font-size:.78rem;letter-spacing:.05em">{{ $bed->status }}</div>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <span class="btn btn-sm btn-light" style="font-size:.75rem">
                        View details <i class="bi bi-arrow-right ms-1"></i>
                    </span>
                </div>
            </a>
        </div>
    {{-- Empty state --}}

    @empty
        <div class="col-12">
            <x-card>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-hospital d-block mb-2" style="font-size:2rem"></i>
                    No beds have been registered yet.
                </div>
            </x-card>
        </div>
    @endforelse
</div>
@endsection
