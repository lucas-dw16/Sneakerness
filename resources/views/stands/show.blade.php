@extends('layouts.app')

@section('title', 'Stand Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-6">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <h2 class="text-2xl font-bold">Stand Details</h2>
                    <p class="text-blue-100 mt-1">Bekijk alle informatie van deze stand</p>
                </div>
                <span class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 text-white font-semibold rounded-lg">
                    {{ $stand->stand_type }}
                </span>
            </div>
        </div>

        <div class="p-6 space-y-6">
            {{-- Status Banner --}}
            @if($stand->verhuurd_status)
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-green-800">Stand Verhuurd</p>
                            <p class="text-sm text-green-700">Deze stand is momenteel verhuurd</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-blue-800">Stand Beschikbaar</p>
                            <p class="text-sm text-blue-700">Deze stand is beschikbaar voor verhuur</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Stand Information Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Evenement --}}
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-start">
                        <div class="bg-blue-100 rounded-lg p-2 mr-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 font-medium">Evenement</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $stand->evenement->naam ?? 'Geen evenement' }}</p>
                            @if($stand->evenement)
                                <p class="text-sm text-gray-500 mt-1">{{ $stand->evenement->locatie }}</p>
                                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($stand->evenement->datum)->format('d-m-Y') }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Verkoper --}}
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-start">
                        <div class="bg-purple-100 rounded-lg p-2 mr-3">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 font-medium">Verkoper</p>
                            @if($stand->verkoper)
                                <p class="text-lg font-semibold text-gray-900">{{ $stand->verkoper->naam }}</p>
                                @if($stand->verkoper->email)
                                    <p class="text-sm text-gray-500 mt-1">{{ $stand->verkoper->email }}</p>
                                @endif
                                @if($stand->verkoper->telefoonnummer)
                                    <p class="text-sm text-gray-500">{{ $stand->verkoper->telefoonnummer }}</p>
                                @endif
                            @else
                                <p class="text-lg font-semibold text-gray-500">Niet toegewezen</p>
                                <p class="text-sm text-gray-500 mt-1">Stand is nog beschikbaar</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Stand Type --}}
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-start">
                        <div class="bg-green-100 rounded-lg p-2 mr-3">
                            <span class="text-2xl">🏪</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 font-medium">Stand Type</p>
                            <p class="text-lg font-semibold text-gray-900">Type {{ $stand->stand_type }}</p>
                            <p class="text-sm text-gray-500 mt-1">
                                @if($stand->stand_type === 'A')
                                    Standaard stand - Basis faciliteiten
                                @elseif($stand->stand_type === 'AA')
                                    Premium stand - Extra ruimte
                                @else
                                    Premium Plus stand - Beste locatie
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Prijs --}}
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-start">
                        <div class="bg-yellow-100 rounded-lg p-2 mr-3">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 font-medium">Prijs</p>
                            <p class="text-lg font-semibold text-gray-900">€ {{ number_format($stand->prijs, 2, ',', '.') }}</p>
                            <p class="text-sm text-gray-500 mt-1">Excl. BTW</p>
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-start">
                        <div class="bg-indigo-100 rounded-lg p-2 mr-3">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 font-medium">Status</p>
                            <p class="text-lg font-semibold text-gray-900">
                                @if($stand->is_actief)
                                    <span class="text-green-600">Actief</span>
                                @else
                                    <span class="text-red-600">Inactief</span>
                                @endif
                            </p>
                            <p class="text-sm text-gray-500 mt-1">
                                @if($stand->verhuurd_status)
                                    Verhuurd
                                @else
                                    Beschikbaar
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Datums --}}
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-start">
                        <div class="bg-pink-100 rounded-lg p-2 mr-3">
                            <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 font-medium">Laatste Update</p>
                            <p class="text-lg font-semibold text-gray-900">{{ \Carbon\Carbon::parse($stand->datum_gewijzigd)->format('d-m-Y') }}</p>
                            <p class="text-sm text-gray-500 mt-1">{{ \Carbon\Carbon::parse($stand->datum_gewijzigd)->format('H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Opmerkingen --}}
            @if($stand->opmerking)
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg">
                    <div class="flex">
                        <svg class="w-6 h-6 text-yellow-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                        <div class="flex-1">
                            <p class="font-semibold text-yellow-800 mb-1">Opmerkingen</p>
                            <p class="text-sm text-yellow-700 whitespace-pre-line">{{ $stand->opmerking }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Action Buttons --}}
            <div class="flex gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('stands.index') }}" class="flex-1 inline-flex justify-center items-center px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Terug naar Overzicht
                </a>
                
                @if(auth()->user()->isOrganisator())
                    <a href="{{ route('stands.edit', $stand) }}" class="flex-1 inline-flex justify-center items-center px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Stand Bewerken
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
