@extends('layouts.app', ['title' => 'Reservation Details', 'subtitle' => 'Reservation #' . $reservation->id])

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 space-y-6">
            <x-card>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full bg-[#EBF4FA] flex items-center justify-center mx-auto mb-3" style="color: #7793b2;">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                    @php
                        $colors = ['upcoming' => 'bg-blue-50 text-blue-700 ring-blue-600/20', 'in_progress' => 'bg-yellow-50 text-yellow-700 ring-yellow-600/20', 'completed' => 'bg-green-50 text-green-700 ring-green-600/20', 'cancelled' => 'bg-red-50 text-red-700 ring-red-600/20'];
                    @endphp
                    <x-badge class="{{ $colors[$reservation->statut] ?? 'bg-gray-50 text-gray-700' }} ring-1 ring-inset capitalize">{{ str_replace('_', ' ', $reservation->statut) }}</x-badge>
                </div>
                <div class="mt-6 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Reservation ID</span>
                        <span class="font-medium text-gray-900">#{{ $reservation->id }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Created</span>
                        <span class="font-medium text-gray-900">{{ $reservation->date_admission_prevue->format('d/m/Y') }}</span>
                    </div>
                </div>
            </x-card>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <x-card header="Patient Information">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-[#EBF4FA] flex items-center justify-center" style="color: #7793b2;">
                        <span class="text-lg font-bold">{{ substr($reservation->patient->nom, 0, 1) }}</span>
                    </div>
                    <div>
                        <a href="{{ route('patients.show', $reservation->id_patient) }}" class="text-lg font-semibold text-gray-900 hover:text-[#7793b2] transition-colors">{{ $reservation->patient->nom }}</a>
                        <p class="text-sm text-gray-500">Patient #{{ $reservation->id_patient }}</p>
                    </div>
                </div>
            </x-card>

            <x-card header="Bed Information">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#EBF4FA] flex items-center justify-center" style="color: #7793b2;">
                        <span class="text-lg font-bold">#{{ $reservation->lit->id }}</span>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-900">Bed #{{ $reservation->lit->id }}</p>
                        <p class="text-sm text-gray-500">{{ $reservation->lit->service->nom }}</p>
                    </div>
                </div>
            </x-card>

            <x-card header="Dates">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Expected Admission</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $reservation->date_admission_prevue->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Expected Discharge</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $reservation->date_sortie_prevue->format('d/m/Y') }}</p>
                    </div>
                </div>
            </x-card>

            <div class="flex gap-3">
                <a href="{{ route('reservations.edit', $reservation->id) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#7793b2] text-white text-sm font-medium rounded-xl hover:bg-[#6882a1] transition-colors shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit
                </a>
                <form action="{{ route('reservations.destroy', $reservation->id) }}" method="POST" onsubmit="return confirm('Cancel this reservation?')" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white text-red-600 text-sm font-medium rounded-xl border border-red-200 hover:bg-red-50 transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        Cancel
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
