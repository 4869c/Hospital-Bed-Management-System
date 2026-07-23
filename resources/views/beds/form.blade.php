@extends('layouts.app', [
    'title' => $bed->exists ? 'Edit Bed' : 'Create Bed',
    'subtitle' => $bed->exists ? 'Update bed information' : 'Add a new bed',
])

@section('content')
    <div class="max-w-2xl mx-auto">
        <x-card>
            <form action="{{ $bed->exists ? route('beds.update', $bed->id) : route('beds.store') }}" method="POST">
                @csrf
                @if ($bed->exists)
                    @method('PUT')
                @endif

                <div class="space-y-5">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select id="status" name="status"
                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('status') border-red-300 @enderror">
                            @foreach (['available', 'occupied', 'cleaning'] as $s)
                                <option value="{{ $s }}" {{ old('status', $bed->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="id_service" class="block text-sm font-medium text-gray-700 mb-1">Service</label>
                        <select id="id_service" name="id_service"
                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#7793b2]/20 focus:border-[#7793b2] outline-none transition-all @error('id_service') border-red-300 @enderror">
                            <option value="">Select a service</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" {{ old('id_service', $bed->id_service) == $service->id ? 'selected' : '' }}>{{ $service->nom }}</option>
                            @endforeach
                        </select>
                        @error('id_service')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center gap-3 mt-8 pt-5 border-t border-gray-100">
                    <button type="submit" class="px-5 py-2.5 bg-[#7793b2] text-white text-sm font-medium rounded-xl hover:bg-[#6882a1] transition-colors shadow-sm">
                        {{ $bed->exists ? 'Update Bed' : 'Create Bed' }}
                    </button>
                    <a href="{{ route('beds.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </x-card>
    </div>
@endsection
