@extends('layouts.app', [
    'title' => $patient->exists ? 'Edit Patient' : 'Create Patient',
    'subtitle' => $patient->exists ? 'Update patient information' : 'Register a new patient',
])

@section('content')
    <div class="max-w-2xl mx-auto">
        <x-card>
            <form action="{{ $patient->exists ? route('patients.update', $patient->id) : route('patients.store') }}" method="POST">
                @csrf
                @if ($patient->exists)
                    @method('PUT')
                @endif

                <div class="space-y-5">
                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" id="nom" name="nom" value="{{ old('nom', $patient->nom) }}" placeholder="Enter patient full name"
                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('nom') border-red-300 @enderror">
                        @error('nom')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                            <input type="tel" id="telephone" name="telephone" value="{{ old('telephone', $patient->telephone) }}" placeholder="Enter phone number"
                                class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('telephone') border-red-300 @enderror">
                            @error('telephone')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_naissance" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                            <input type="date" id="date_naissance" name="date_naissance" value="{{ old('date_naissance', $patient->date_naissance?->format('Y-m-d')) }}"
                                class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('date_naissance') border-red-300 @enderror">
                            @error('date_naissance')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="adresse" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                        <textarea id="adresse" name="adresse" rows="3" placeholder="Enter address"
                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all resize-none @error('adresse') border-red-300 @enderror">{{ old('adresse', $patient->adresse) }}</textarea>
                        @error('adresse')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center gap-3 mt-8 pt-5 border-t border-gray-100">
                    <button type="submit" class="px-5 py-2.5 bg-[#7793b2] text-white text-sm font-medium rounded-xl hover:bg-[#6882a1] transition-colors shadow-sm">
                        {{ $patient->exists ? 'Update Patient' : 'Create Patient' }}
                    </button>
                    <a href="{{ route('patients.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </x-card>
    </div>
@endsection
