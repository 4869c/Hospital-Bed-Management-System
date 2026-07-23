@extends('layouts.app', ['title' => 'Dashboard', 'subtitle' => 'Hospital Activity Overview'])

@section('content')
    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        <x-stat-card
            label="Occupancy Rate"
            :value="$occupancyRate . '%'"
            bgColor="#EBF4FA"
        >
            <x-slot:icon>
                <svg class="w-5 h-5" style="color: #7793b2;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Avg. LOS"
            :value="$averageLOS . ' days'"
            bgColor="#F0F9FF"
        >
            <x-slot:icon>
                <svg class="w-5 h-5 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Available Beds"
            :value="$availableBeds"
            bgColor="#F0FDF4"
        >
            <x-slot:icon>
                <svg class="w-5 h-5 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Occupied Beds"
            :value="$occupiedBeds"
            bgColor="#FEF2F2"
        >
            <x-slot:icon>
                <svg class="w-5 h-5 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12a9 9 0 1 1 18 0 9 9 0 0 1-18 0Z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Today Admissions"
            :value="$todayAdmissions"
            bgColor="#FFF7ED"
        >
            <x-slot:icon>
                <svg class="w-5 h-5 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.746 3.746 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.746 3.746 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Upcoming"
            :value="$upcomingReservations"
            bgColor="#F5F3FF"
        >
            <x-slot:icon>
                <svg class="w-5 h-5 text-purple-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <x-chart-card title="Occupancy by Service">
            <div class="space-y-3">
                @forelse ($occupancyByService as $item)
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-medium text-gray-700 w-32 shrink-0 truncate" title="{{ $item['service'] }}">{{ $item['service'] }}</span>
                        <div class="flex-1 h-2.5 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500" style="width: {{ $item['rate'] }}%; background-color: #7793b2;"></div>
                        </div>
                        <span class="text-sm font-semibold text-gray-700 w-14 text-right tabular-nums">{{ number_format($item['rate'], 1) }}%</span>
                        <span class="text-xs text-gray-400 w-16 text-right tabular-nums">{{ $item['occupied_beds'] }}/{{ $item['total_beds'] }}</span>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm py-8 text-center">No occupancy data available.</p>
                @endforelse
            </div>
        </x-chart-card>

        <x-chart-card title="Estimated Bed Availability">
            <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                @forelse ($bedAvailability as $bed)
                    <div class="flex items-center justify-between px-3 py-2.5 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-medium text-gray-700">Bed #{{ $bed['bed_id'] }}</span>
                            <span class="text-xs text-gray-500">{{ $bed['service'] }}</span>
                        </div>
                        <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Available {{ $bed['available_on'] }}</span>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm py-8 text-center">No bed availability data.</p>
                @endforelse
            </div>
        </x-chart-card>
    </div>

    {{-- Tables Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-card header="Recent Reservations">
            <x-table :header="['Patient', 'Bed', 'Admission', 'Discharge', 'Status']">
                @forelse ($recentReservations as $reservation)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <a href="{{ route('patients.show', $reservation->id_patient) }}" class="text-[#7793b2] hover:underline font-medium">{{ $reservation->patient->nom }}</a>
                        </td>
                        <td class="px-4 py-3 text-gray-600 tabular-nums">#{{ $reservation->lit->id }}</td>
                        <td class="px-4 py-3 text-gray-600 tabular-nums">{{ $reservation->date_admission_prevue->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-600 tabular-nums">{{ $reservation->date_sortie_prevue->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            @php
                                $statusColors = [
                                    'upcoming' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                    'in_progress' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                    'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                    'cancelled' => 'bg-red-50 text-red-700 ring-red-600/20',
                                ];
                                $color = $statusColors[$reservation->statut] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20';
                            @endphp
                            <x-badge class="{{ $color }} ring-1 ring-inset capitalize">{{ str_replace('_', ' ', $reservation->statut) }}</x-badge>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center">
                            <p class="text-gray-400 text-sm">No reservations found.</p>
                        </td>
                    </tr>
                @endforelse
            </x-table>
        </x-card>

        <x-card header="Current Stays">
            <x-table :header="['Patient', 'Bed', 'Admission', 'Discharge', 'Duration']">
                @forelse ($currentStays as $stay)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <a href="{{ route('patients.show', $stay->id_patient) }}" class="text-[#7793b2] hover:underline font-medium">{{ $stay->patient->nom }}</a>
                        </td>
                        <td class="px-4 py-3 text-gray-600 tabular-nums">#{{ $stay->lit->id }}</td>
                        <td class="px-4 py-3 text-gray-600 tabular-nums">{{ $stay->date_admission->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-600 tabular-nums">{{ $stay->date_de_sortie->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <x-badge class="bg-[#EBF4FA] text-[#7793b2] ring-1 ring-inset ring-[#7793b2]/20 tabular-nums">
                                {{ $stay->date_admission->diffInDays($stay->date_de_sortie) }} days
                            </x-badge>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center">
                            <p class="text-gray-400 text-sm">No active stays.</p>
                        </td>
                    </tr>
                @endforelse
            </x-table>
        </x-card>
    </div>
@endsection
