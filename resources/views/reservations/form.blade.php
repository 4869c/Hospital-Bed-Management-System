@extends('layouts.app', [
    'title' => $reservation->exists ? 'Edit Reservation' : 'Create Reservation',
    'subtitle' => $reservation->exists ? 'Update reservation details' : 'Create a new bed reservation',
])

@section('content')
    <div class="max-w-2xl mx-auto">
        <x-card>
            <form action="{{ $reservation->exists ? route('reservations.update', $reservation->id) : route('reservations.store') }}" method="POST">
                @csrf
                @if ($reservation->exists)
                    @method('PUT')
                @endif

                <div class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="id_patient" class="block text-sm font-medium text-gray-700 mb-1">Patient</label>
                            <select id="id_patient" name="id_patient"
                                class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('id_patient') border-red-300 @enderror">
                                <option value="">Select patient</option>
                                @foreach ($patients as $patient)
                                    <option value="{{ $patient->id }}" {{ old('id_patient', $reservation->id_patient) == $patient->id ? 'selected' : '' }}>{{ $patient->nom }}</option>
                                @endforeach
                            </select>
                            @error('id_patient')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="id_lit" class="block text-sm font-medium text-gray-700 mb-1">Bed</label>
                            <select id="id_lit" name="id_lit"
                                class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('id_lit') border-red-300 @enderror">
                                <option value="">Select bed</option>
                                @foreach ($beds as $bed)
                                    <option value="{{ $bed->id }}" {{ old('id_lit', $reservation->id_lit) == $bed->id ? 'selected' : '' }}>#{{ $bed->id }} — {{ $bed->service->nom ?? 'N/A' }}</option>
                                @endforeach
                            </select>
                            @error('id_lit')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="date_admission_prevue" class="block text-sm font-medium text-gray-700 mb-1">Expected Admission</label>
                            <input type="date" id="date_admission_prevue" name="date_admission_prevue" value="{{ old('date_admission_prevue', $reservation->date_admission_prevue?->format('Y-m-d')) }}"
                                class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('date_admission_prevue') border-red-300 @enderror">
                            @error('date_admission_prevue')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_sortie_prevue" class="block text-sm font-medium text-gray-700 mb-1">Expected Discharge</label>
                            <input type="date" id="date_sortie_prevue" name="date_sortie_prevue" value="{{ old('date_sortie_prevue', $reservation->date_sortie_prevue?->format('Y-m-d')) }}"
                                class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('date_sortie_prevue') border-red-300 @enderror">
                            @error('date_sortie_prevue')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="statut" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select id="statut" name="statut"
                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('statut') border-red-300 @enderror">
                            @foreach (['upcoming', 'in_progress', 'completed', 'cancelled'] as $s)
                                <option value="{{ $s }}" {{ old('statut', $reservation->statut) === $s ? 'selected' : '' }}>{{ str_replace('_', ' ', ucfirst($s)) }}</option>
                            @endforeach
                        </select>
                        @error('statut')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center gap-3 mt-8 pt-5 border-t border-gray-100">
                    <button type="submit" class="px-5 py-2.5 bg-[#7793b2] text-white text-sm font-medium rounded-xl hover:bg-[#6882a1] transition-colors shadow-sm">
                        {{ $reservation->exists ? 'Update Reservation' : 'Create Reservation' }}
                    </button>
                    <a href="{{ route('reservations.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </x-card>
    </div>
@endsection
