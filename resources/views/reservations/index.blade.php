@extends('layouts.app', ['title' => 'Reservations', 'subtitle' => 'All bed reservations'])

@section('content')
    <x-card header="Reservations">
        <x-slot:headerAction>
            <a href="{{ route('reservations.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-white bg-[#7793b2] rounded-lg hover:bg-[#6882a1] transition-colors">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Reservation
            </a>
        </x-slot:headerAction>
        <x-table :header="['Patient', 'Bed', 'Admission', 'Discharge', 'Status', '']">
            @forelse ($reservations as $reservation)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <a href="{{ route('patients.show', $reservation->id_patient) }}" class="text-[#7793b2] hover:underline font-medium">{{ $reservation->patient->nom }}</a>
                    </td>
                    <td class="px-4 py-3 text-gray-600">#{{ $reservation->lit->id }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $reservation->date_admission_prevue->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $reservation->date_sortie_prevue->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">
                        @php
                            $colors = [
                                'upcoming' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                'in_progress' => 'bg-yellow-50 text-yellow-700 ring-yellow-600/20',
                                'completed' => 'bg-green-50 text-green-700 ring-green-600/20',
                                'cancelled' => 'bg-red-50 text-red-700 ring-red-600/20',
                            ];
                        @endphp
                        <x-badge class="{{ $colors[$reservation->statut] ?? 'bg-gray-50 text-gray-700' }} ring-1 ring-inset capitalize">{{ str_replace('_', ' ', $reservation->statut) }}</x-badge>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('reservations.show', $reservation->id) }}" class="text-[#7793b2] hover:underline text-xs">View</a>
                            <span class="text-gray-300">|</span>
                            <a href="{{ route('reservations.edit', $reservation->id) }}" class="text-[#7793b2] hover:underline text-xs">Edit</a>
                            <span class="text-gray-300">|</span>
                            <form action="{{ route('reservations.destroy', $reservation->id) }}" method="POST" onsubmit="return confirm('Cancel this reservation?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:underline">Cancel</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-gray-400">No reservations found.</td>
                </tr>
            @endforelse
        </x-table>
    </x-card>
@endsection
