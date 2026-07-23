@extends('layouts.app', ['title' => 'Appointments', 'subtitle' => 'Latest reservations and admissions'])

@section('content')
    <x-card>
        <x-table :header="['Appointment', 'Patient', 'Bed', 'Status']">
            @forelse ($appointments as $appointment)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <a href="{{ route('appointments.show', $appointment->id) }}" class="inline-flex items-center gap-2 font-medium text-gray-900 hover:text-[#7793b2] transition-colors">
                            <span class="w-8 h-8 rounded-lg bg-[#EBF4FA] flex items-center justify-center text-xs font-semibold text-[#7793b2]">
                                #{{ $appointment->id }}
                           </span>
                            Appointment #{{ $appointment->id }}
                       </a>
                   </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('patients.show', $appointment->id_patient) }}" class="text-[#7793b2] hover:underline font-medium">
                            {{ $appointment->patient->nom }}
                       </a>
                   </td>
                    <td class="px-4 py-3 text-gray-600 tabular-nums">#{{ $appointment->lit->id }}</td>
                    <td class="px-4 py-3">
                        @php
                            $statusColors = [
                                'upcoming' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                'in_progress' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                'cancelled' => 'bg-red-50 text-red-700 ring-red-600/20',
                            ];
                            $color = $statusColors[$appointment->statut] ?? 'bg-gray-50 text-gray-700 ring-gray-600/20';
                        @endphp
                        <x-badge class="{{ $color }} ring-1 ring-inset capitalize">{{ str_replace('_', ' ', $appointment->statut)}}</x-badge>
                   </td>
               </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-16 text-center">
                        <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                           </svg>
                       </div>
                        <p class="text-sm text-gray-400">No appointments yet</p>
                   </td>
               </tr>
            @endforelse
       </x-table>
   </x-card>
@endsection
