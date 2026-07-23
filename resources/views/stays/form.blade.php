@extends('layouts.app', [
    'title' => $stay->exists ? 'Edit Stay' : 'Create Stay',
    'subtitle' => $stay->exists ? 'Update stay details' : 'Record a new patient stay',
])

@section('content')
    <div class="max-w-2xl mx-auto">
        <x-card>
            <form action="{{ $stay->exists ? route('stays.update', $stay->id) : route('stays.store') }}" method="POST">
                @csrf
                @if ($stay->exists)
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
                                    <option value="{{ $patient->id }}" {{ old('id_patient', $stay->id_patient) == $patient->id ? 'selected' : '' }}>{{ $patient->nom }}</option>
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
                                    <option value="{{ $bed->id }}" {{ old('id_lit', $stay->id_lit) == $bed->id ? 'selected' : '' }}>#{{ $bed->id }} — {{ $bed->service->nom ?? 'N/A' }}</option>
                                @endforeach
                            </select>
                            @error('id_lit')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="date_admission" class="block text-sm font-medium text-gray-700 mb-1">Admission Date</label>
                            <input type="date" id="date_admission" name="date_admission" value="{{ old('date_admission', $stay->date_admission?->format('Y-m-d')) }}"
                                class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('date_admission') border-red-300 @enderror">
                            @error('date_admission')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_de_sortie" class="block text-sm font-medium text-gray-700 mb-1">Discharge Date</label>
                            <input type="date" id="date_de_sortie" name="date_de_sortie" value="{{ old('date_de_sortie', $stay->date_de_sortie?->format('Y-m-d')) }}"
                                class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('date_de_sortie') border-red-300 @enderror">
                            @error('date_de_sortie')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 mt-8 pt-5 border-t border-gray-100">
                    <button type="submit" class="px-5 py-2.5 bg-[#7793b2] text-white text-sm font-medium rounded-xl hover:bg-[#6882a1] transition-colors shadow-sm">
                        {{ $stay->exists ? 'Update Stay' : 'Create Stay' }}
                    </button>
                    <a href="{{ route('stays.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </x-card>
    </div>
@endsection
