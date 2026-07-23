@extends('layouts.app', ['title' => 'Services', 'subtitle' => 'Hospital departments and occupancy'])

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($services as $service)
            @php
                $totalBeds = $service->lits->count();
                $occupiedBeds = $service->lits->where('status', 'occupied')->count();
                $availableBeds = $service->lits->where('status', 'available')->count();
                $cleaningBeds = $service->lits->where('status', 'cleaning')->count();
                $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 1) : 0;
            @endphp
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-all duration-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $service->nom }}</h3>
                    <span class="text-xs text-gray-400">{{ $totalBeds }} beds</span>
                </div>

                <div class="mb-4">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-500">Occupancy</span>
                        <span class="font-semibold text-gray-700">{{ $occupancyRate }}%</span>
                    </div>
                    <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500" style="width: {{ $occupancyRate }}%; background-color: #7793b2;"></div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="text-center p-2 bg-green-50 rounded-lg">
                        <p class="text-lg font-bold text-green-600">{{ $availableBeds }}</p>
                        <p class="text-xs text-green-600">Available</p>
                    </div>
                    <div class="text-center p-2 bg-red-50 rounded-lg">
                        <p class="text-lg font-bold text-red-600">{{ $occupiedBeds }}</p>
                        <p class="text-xs text-red-600">Occupied</p>
                    </div>
                    <div class="text-center p-2 bg-orange-50 rounded-lg">
                        <p class="text-lg font-bold text-orange-600">{{ $cleaningBeds }}</p>
                        <p class="text-xs text-orange-600">Cleaning</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-400">
                <p>No services configured.</p>
            </div>
        @endforelse
    </div>
@endsection
