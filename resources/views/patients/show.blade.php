@extends('layouts.app', ['title' => 'Patient Details', 'subtitle' => $patient->nom])

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Patient Information Card --}}
        <div class="lg:col-span-1 space-y-6">
            <x-card>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full bg-[#EBF4FA] flex items-center justify-center mx-auto mb-3" style="color: #7793b2;">
                        <span class="text-xl font-bold">{{ substr($patient->nom, 0, 1) }}</span>
                    </div>
                    <h2 class="text-lg font-semibold text-gray-900">{{ $patient->nom }}</h2>
                    <p class="text-sm text-gray-500">Patient #{{ $patient->id }}</p>
                </div>
                <div class="mt-6 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Phone</span>
                        <span class="font-medium text-gray-900">{{ $patient->telephone ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Birth Date</span>
                        <span class="font-medium text-gray-900">{{ isset($patient->date_naissance) ? $patient->date_naissance->format('d/m/Y') : '—' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Address</span>
                        <span class="font-medium text-gray-900">{{ $patient->adresse ?? '—' }}</span>
                    </div>
                </div>
            </x-card>

            {{-- Statistics --}}
            <x-card header="Statistics">
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Total Stays</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $patient->sejours->count() }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Total Reservations</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $patient->reservations->count() }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Last Stay</p>
                        <p class="text-sm font-medium text-gray-900">
                            {{ $patient->sejours->sortByDesc('date_admission')->first()?->date_admission->format('d/m/Y') ?? '—' }}
                        </p>
                    </div>
                </div>
            </x-card>
        </div>

        {{-- Reservations & Stays --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Reservations --}}
            <x-card header="Reservations">
                <x-slot:headerAction>
                    <a href="{{ route('reservations.create', ['id_patient' => $patient->id]) }}" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-white bg-[#7793b2] rounded-lg hover:bg-[#6882a1] transition-colors">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Add Reservation
                    </a>
                </x-slot:headerAction>
                <x-table :header="['Bed', 'Admission', 'Discharge', 'Status', '']">
                    @forelse ($patient->reservations as $reservation)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 font-medium text-gray-900">#{{ $reservation->lit->id }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $reservation->date_admission_prevue->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $reservation->date_sortie_prevue->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $colors = ['upcoming' => 'bg-blue-50 text-blue-700 ring-blue-600/20', 'in_progress' => 'bg-yellow-50 text-yellow-700 ring-yellow-600/20', 'completed' => 'bg-green-50 text-green-700 ring-green-600/20', 'cancelled' => 'bg-red-50 text-red-700 ring-red-600/20'];
                                @endphp
                                <x-badge class="{{ $colors[$reservation->statut] ?? 'bg-gray-50 text-gray-700' }} ring-1 ring-inset">{{ $reservation->statut }}</x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('reservations.destroy', $reservation->id) }}" method="POST" onsubmit="return confirm('Cancel this reservation?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 transition-colors">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">No reservations.</td>
                        </tr>
                    @endforelse
                </x-table>
            </x-card>

            {{-- Stays --}}
            <x-card header="Stays">
                <x-slot:headerAction>
                    <a href="{{ route('stays.create', ['id_patient' => $patient->id]) }}" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-white bg-[#7793b2] rounded-lg hover:bg-[#6882a1] transition-colors">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Add Stay
                    </a>
                </x-slot:headerAction>
                <x-table :header="['Bed', 'Admission', 'Discharge', 'Duration', '']">
                    @forelse ($patient->sejours as $stay)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 font-medium text-gray-900">#{{ $stay->lit->id }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $stay->date_admission->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $stay->date_de_sortie->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <x-badge class="bg-[#EBF4FA] text-[#7793b2] ring-1 ring-inset ring-[#7793b2]/20">
                                    {{ $stay->date_admission->diffInDays($stay->date_de_sortie) }} days
                                </x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('stays.destroy', $stay->id) }}" method="POST" onsubmit="return confirm('Delete this stay?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 transition-colors">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">No stays recorded.</td>
                        </tr>
                    @endforelse
                </x-table>
            </x-card>
        </div>
    </div>
@endsection
