@extends('layouts.app', ['title' => 'Beds', 'subtitle' => 'Monitor bed availability and status'])

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 flex-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Beds</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $beds->count() }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-green-100 p-4" style="border-left: 3px solid #22c55e;">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Available</p>
                <p class="text-2xl font-bold text-green-600 mt-1">{{ $beds->where('status', 'available')->count() }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-red-100 p-4" style="border-left: 3px solid #ef4444;">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Occupied</p>
                <p class="text-2xl font-bold text-red-600 mt-1">{{ $beds->where('status', 'occupied')->count() }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-orange-100 p-4" style="border-left: 3px solid #f97316;">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Cleaning</p>
                <p class="text-2xl font-bold text-orange-600 mt-1">{{ $beds->where('status', 'cleaning')->count() }}</p>
            </div>
        </div>
        <a href="{{ route('beds.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-white bg-[#7793b2] rounded-xl hover:bg-[#6882a1] transition-colors shadow-sm ml-4 shrink-0">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Add Bed
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse ($beds as $bed)
            @php
                $statusColors = [
                    'available' => 'bg-green-50 border-green-200 text-green-700',
                    'occupied' => 'bg-red-50 border-red-200 text-red-700',
                    'cleaning' => 'bg-orange-50 border-orange-200 text-orange-700',
                ];
                $dotColors = [
                    'available' => 'bg-green-500',
                    'occupied' => 'bg-red-500',
                    'cleaning' => 'bg-orange-500',
                ];
                $color = $statusColors[$bed->status] ?? 'bg-gray-50 border-gray-200 text-gray-700';
                $dot = $dotColors[$bed->status] ?? 'bg-gray-500';
            @endphp
            <div class="{{ $color }} border rounded-xl p-4 hover:shadow-md transition-all duration-200">
                <a href="{{ route('beds.show', $bed->id) }}" class="block">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-lg font-bold">#{{ $bed->id }}</span>
                        <span class="flex items-center gap-1.5 text-xs font-medium">
                            <span class="w-2 h-2 rounded-full {{ $dot }}"></span>
                            {{ ucfirst($bed->status) }}
                        </span>
                    </div>
                    <div class="text-sm opacity-80">{{ $bed->service->nom }}</div>
                </a>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-white/50">
                    <a href="{{ route('beds.edit', $bed->id) }}" class="text-xs text-[#7793b2] hover:underline">Edit</a>
                    <span class="text-gray-300">|</span>
                    <form action="{{ route('beds.destroy', $bed->id) }}" method="POST" onsubmit="return confirm('Delete this bed?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-500 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-400">
                <p>No beds found.</p>
            </div>
        @endforelse
    </div>
@endsection
