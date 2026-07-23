@extends('layouts.app', ['title' => 'Stays', 'subtitle' => 'All patient stays'])

@section('content')
    <x-card header="Stays">
        <x-slot:headerAction>
            <a href="{{ route('stays.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-white bg-[#7793b2] rounded-lg hover:bg-[#6882a1] transition-colors">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Stay
            </a>
        </x-slot:headerAction>
        <x-table :header="['Patient', 'Bed', 'Admission', 'Discharge', 'Duration', '']">
            @forelse ($stays as $stay)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <a href="{{ route('patients.show', $stay->id_patient) }}" class="text-[#7793b2] hover:underline font-medium">{{ $stay->patient->nom }}</a>
                    </td>
                    <td class="px-4 py-3 text-gray-600">#{{ $stay->lit->id }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $stay->date_admission->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $stay->date_de_sortie->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">
                        <x-badge class="bg-[#EBF4FA] text-[#7793b2] ring-1 ring-inset ring-[#7793b2]/20">
                            {{ $stay->date_admission->diffInDays($stay->date_de_sortie) }} days
                        </x-badge>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('stays.show', $stay->id) }}" class="text-[#7793b2] hover:underline text-xs">View</a>
                            <span class="text-gray-300">|</span>
                            <a href="{{ route('stays.edit', $stay->id) }}" class="text-[#7793b2] hover:underline text-xs">Edit</a>
                            <span class="text-gray-300">|</span>
                            <form action="{{ route('stays.destroy', $stay->id) }}" method="POST" onsubmit="return confirm('Delete this stay?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-gray-400">No stays recorded.</td>
                </tr>
            @endforelse
        </x-table>
    </x-card>
@endsection
