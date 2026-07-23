@extends('layouts.app', ['title' => 'Stay Details', 'subtitle' => 'Stay #' . $stay->id])

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 space-y-6">
            <x-card>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full bg-[#EBF4FA] flex items-center justify-center mx-auto mb-3" style="color: #7793b2;">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold text-gray-900">Stay #{{ $stay->id }}</h2>
                    <p class="text-sm text-gray-500">{{ $stay->date_admission->format('d/m/Y') }} — {{ $stay->date_de_sortie->format('d/m/Y') }}</p>
                </div>
                <div class="mt-6 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Duration</span>
                        <span class="font-semibold text-gray-900">{{ $stay->date_admission->diffInDays($stay->date_de_sortie) }} days</span>
                    </div>
                </div>
            </x-card>

            <x-card header="Patient">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#EBF4FA] flex items-center justify-center" style="color: #7793b2;">
                        <span class="font-bold">{{ substr($stay->patient->nom, 0, 1) }}</span>
                    </div>
                    <div>
                        <a href="{{ route('patients.show', $stay->id_patient) }}" class="font-medium text-gray-900 hover:text-[#7793b2] transition-colors">{{ $stay->patient->nom }}</a>
                        <p class="text-xs text-gray-500">Patient #{{ $stay->id_patient }}</p>
                    </div>
                </div>
            </x-card>

            <x-card header="Bed">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-[#EBF4FA] flex items-center justify-center" style="color: #7793b2;">
                        <span class="font-bold">#{{ $stay->lit->id }}</span>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Bed #{{ $stay->lit->id }}</p>
                        <p class="text-xs text-gray-500">{{ $stay->lit->service->nom }}</p>
                    </div>
                </div>
            </x-card>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="flex gap-3">
                <a href="{{ route('stays.edit', $stay->id) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#7793b2] text-white text-sm font-medium rounded-xl hover:bg-[#6882a1] transition-colors shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit
                </a>
                <form action="{{ route('stays.destroy', $stay->id) }}" method="POST" onsubmit="return confirm('Delete this stay?')" class="flex-1">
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

            <x-card header="Timeline">
                <div class="space-y-6">
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-3.5 h-3.5 rounded-full bg-green-500 ring-4 ring-green-100"></div>
                            <div class="w-0.5 flex-1 bg-gray-200"></div>
                        </div>
                        <div class="pb-2">
                            <p class="text-sm font-semibold text-gray-900">Admission</p>
                            <p class="text-xs text-gray-500">{{ $stay->date_admission->format('l, d F Y') }}</p>
                            <p class="text-xs text-gray-400 mt-1">Patient admitted to Bed #{{ $stay->lit->id }} in {{ $stay->lit->service->nom }}</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-3.5 h-3.5 rounded-full bg-red-500 ring-4 ring-red-100"></div>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Discharge</p>
                            <p class="text-xs text-gray-500">{{ $stay->date_de_sortie->format('l, d F Y') }}</p>
                            <p class="text-xs text-gray-400 mt-1">Patient discharged after {{ $stay->date_admission->diffInDays($stay->date_de_sortie) }} days</p>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
@endsection
