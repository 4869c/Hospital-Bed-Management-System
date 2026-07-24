{{-- =====================================================================
    services/index.blade.php
    Displays each hospital service as a card: total beds, occupied beds,
    available beds and occupancy rate with a progress bar.
===================================================================== --}}
@extends('layouts.app')

@section('title', 'Services')

@php
    $allBeds = $services->flatMap(fn ($s) => $s->lits)->count();
    $allOccupied = $services->flatMap(fn ($s) => $s->lits)
        ->filter(fn ($lit) => $lit->status === 'occupied')->count();
    $globalRate = $allBeds ? round(($allOccupied / $allBeds) * 100, 1) : 0;
@endphp

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h2 class="h4 m-0 fw-bold text-brand-dark">Services</h2>
        <p class="text-muted m-0" style="font-size:.88rem">{{ $services->count() }} service(s) · {{ $allBeds }} beds.</p>
    </div>
</div>

{{-- Global occupancy summary --}}
<div class="row g-3 mb-2">
    <div class="col-12 col-md-9">
        <x-card title="Global bed occupancy" icon="bi-pie-chart">
            <div class="d-flex align-items-center gap-3 mb-2">
                <div class="hb-progress flex-grow-1">
                    <div class="hb-progress-bar"
                         style="width:{{ min(100, $globalRate) }}%;background:{{ $globalRate >= 90 ? '#dc2626' : ($globalRate >= 70 ? '#d97706' : 'var(--hb-brand)') }}"></div>
                </div>
                <div class="fw-bold" style="min-width:60px;text-align:right">{{ $globalRate }}%</div>
            </div>
            <div class="d-flex flex-wrap gap-3 text-muted" style="font-size:.85rem">
                <span><i class="bi bi-square-fill text-success me-1"></i> {{ $allBeds - $allOccupied }} available</span>
                <span><i class="bi bi-square-fill text-danger me-1"></i> {{ $allOccupied }} occupied</span>
            </div>
        </x-card>
    </div>
    <div class="col-12 col-md-3">
        <x-stat-card label="Avg. Occupancy" value="{{ $globalRate }}%"
                     icon="bi-graph-up" color="var(--hb-brand)"
                     hint="Across all services" />
    </div>
</div>

{{-- Service cards grid --}}
<div class="row g-3">
    @forelse ($services as $service)
        @php
            $totalBeds   = $service->lits->count();
            $occupied    = $service->lits->where('status', 'occupied')->count();
            $available   = $service->lits->where('status', 'available')->count();
            $cleaning    = $service->lits->where('status', 'cleaning')->count();
            $occupancy   = $totalBeds ? round(($occupied / $totalBeds) * 100, 1) : 0;
            $barColor    = $occupancy >= 90 ? '#dc2626' : ($occupancy >= 70 ? '#d97706' : 'var(--hb-brand)');
        @endphp
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="hb-card h-100">
                <div class="hb-card-body">
                    {{-- Header --}}
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-3 bg-brand-light d-flex align-items-center justify-content-center"
                                 style="width:42px;height:42px;color:var(--hb-brand-dark)">
                                <i class="bi bi-building" style="font-size:1.15rem"></i>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $service->nom }}</div>
                                <div class="text-muted" style="font-size:.75rem">Service #{{ $service->id }}</div>
                            </div>
                        </div>
                        <span class="badge bg-brand-light text-brand-dark" style="font-size:.72rem">{{ $totalBeds }} beds</span>
                    </div>

                    {{-- Bed counts --}}
                    <div class="row g-2 text-center mb-3">
                        <div class="col">
                            <div class="rounded-3 p-2 h-100" style="background:#dcfce7">
                                <div class="fw-bold text-success">{{ $available }}</div>
                                <div class="text-muted" style="font-size:.72rem">Available</div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="rounded-3 p-2 h-100" style="background:#fee2e2">
                                <div class="fw-bold text-danger">{{ $occupied }}</div>
                                <div class="text-muted" style="font-size:.72rem">Occupied</div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="rounded-3 p-2 h-100" style="background:#ffedd5">
                                <div class="fw-bold" style="color:#d97706">{{ $cleaning }}</div>
                                <div class="text-muted" style="font-size:.72rem">Cleaning</div>
                            </div>
                        </div>
                    </div>

                    {{-- Occupancy rate --}}
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted" style="font-size:.82rem">Occupancy rate</span>
                        <span class="fw-semibold" style="font-size:.82rem">{{ $occupancy }}%</span>
                    </div>
                    <div class="hb-progress"><div class="hb-progress-bar" style="width:{{ min(100, $occupancy) }}%;background:{{ $barColor }}"></div></div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <x-card>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-buildings d-block mb-2" style="font-size:2rem"></i>
                    No services registered yet.
                </div>
            </x-card>
        </div>
    @endforelse
</div>
@endsection
