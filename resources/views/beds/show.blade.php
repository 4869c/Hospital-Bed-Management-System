@extends('layouts.app', ['title' => 'Bed Details', 'subtitle' => 'Bed #' . $bed->id])

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 space-y-6">
            <x-card>
                @php
                    $statusDot = match($bed->status) {
                        'available' => 'bg-green-500',
                        'occupied' => 'bg-red-500',
                        'cleaning' => 'bg-orange-500',
                        default => 'bg-gray-500',
                    };
                @endphp
                <div class="text-center">
                    <div class="w-16 h-16 rounded-xl bg-[#EBF4FA] flex items-center justify-center mx-auto mb-3" style="color: #7793b2;">
                        <span class="text-2xl font-bold">#{{ $bed->id }}</span>
                    </div>
                    <div class="flex items-center justify-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $statusDot }}"></span>
                        <span class="text-sm font-medium capitalize">{{ $bed->status }}</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">{{ $bed->service->nom }}</p>
                </div>
            </x-card>

            <x-card header="Estimated Availability">
                <p class="text-sm text-gray-600">Based on current occupancy and average LOS.</p>
            </x-card>

            <div class="flex gap-3">
                <a href="{{ route('beds.edit', $bed->id) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#7793b2] text-white text-sm font-medium rounded-xl hover:bg-[#6882a1] transition-colors shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit
                </a>
                <form action="{{ route('beds.destroy', $bed->id) }}" method="POST" onsubmit="return confirm('Delete this bed?')" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white text-red-600 text-sm font-medium rounded-xl border border-red-200 hover:bg-red-50 transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <x-card header="Current Reservation">
                <x-table :header="['Patient', 'Admission', 'Discharge', 'Status']">
                    @forelse ($bed->reservations->whereIn('statut', ['upcoming', 'in_progress']) as $reservation)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3">
                                <a href="{{ route('patients.show', $reservation->id_patient) }}" class="text-[#7793b2] hover:underline font-medium">{{ $reservation->patient->nom }}</a>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $reservation->date_admission_prevue->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $reservation->date_sortie_prevue->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $colors = ['upcoming' => 'bg-blue-50 text-blue-700 ring-blue-600/20', 'in_progress' => 'bg-yellow-50 text-yellow-700 ring-yellow-600/20'];
                                @endphp
                                <x-badge class="{{ $colors[$reservation->statut] ?? 'bg-gray-50 text-gray-700' }} ring-1 ring-inset">{{ $reservation->statut }}</x-badge>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-400">No active reservations.</td>
                        </tr>
                    @endforelse
                </x-table>
            </x-card>

            <x-card header="Current Stay">
                <x-table :header="['Patient', 'Admission', 'Discharge', 'Duration']">
                    @forelse ($bed->sejours->where('date_de_sortie', '>=', now()) as $stay)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3">
                                <a href="{{ route('patients.show', $stay->id_patient) }}" class="text-[#7793b2] hover:underline font-medium">{{ $stay->patient->nom }}</a>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $stay->date_admission->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $stay->date_de_sortie->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <x-badge class="bg-[#EBF4FA] text-[#7793b2] ring-1 ring-inset ring-[#7793b2]/20">
                                    {{ $stay->date_admission->diffInDays($stay->date_de_sortie) }} days
                                </x-badge>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-400">No active stay.</td>
                        </tr>
                    @endforelse
                </x-table>
            </x-card>

            <x-card header="History">
                <div class="space-y-4">
                    @forelse ($bed->sejours->sortByDesc('date_admission') as $stay)
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <div class="w-3 h-3 rounded-full bg-[#7793b2]"></div>
                                <div class="w-0.5 flex-1 bg-gray-200"></div>
                            </div>
                            <div class="pb-4">
                                <p class="text-sm font-medium text-gray-900">{{ $stay->patient->nom }}</p>
                                <p class="text-xs text-gray-500">{{ $stay->date_admission->format('d/m/Y') }} — {{ $stay->date_de_sortie->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-400 py-8">No history available.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
@endsection
