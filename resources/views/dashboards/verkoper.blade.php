@extends('layouts.app')

@section('title', '🧢 Verkoper Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-yellow-500 to-orange-500 rounded-lg shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">🧢 Welkom, {{ auth()->user()->name }}!</h1>
        <p class="text-yellow-100">Jouw verkoper dashboard - Beheer je stands en contactpersonen</p>
    </div>

    {{-- Statistieken Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Mijn Stands --}}
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Mijn Stands</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $mijn_stands->count() }}</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full">
                    <span class="text-3xl">🏬</span>
                </div>
            </div>
            <a href="{{ route('stands.index') }}" class="text-yellow-600 hover:text-yellow-700 text-sm font-medium mt-4 inline-block">
                Bekijk alle stands →
            </a>
        </div>

        {{-- Contactpersonen --}}
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Contactpersonen</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $contactpersonen_count }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <span class="text-3xl">☎️</span>
                </div>
            </div>
            <a href="{{ route('contactpersonen.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium mt-4 inline-block">
                Beheer contactpersonen →
            </a>
        </div>

        {{-- Aankomende Events --}}
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Aankomende Events</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $aankomende_events->count() }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <span class="text-3xl">🎪</span>
                </div>
            </div>
            <a href="{{ route('evenementen.index') }}" class="text-purple-600 hover:text-purple-700 text-sm font-medium mt-4 inline-block">
                Bekijk evenementen →
            </a>
        </div>
    </div>

    {{-- Mijn Stands Overzicht --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">🏬 Mijn Stands</h2>
        
        @if($mijn_stands->isEmpty())
            <div class="text-center py-12 text-gray-500">
                <span class="text-6xl mb-4 block">🏬</span>
                <p class="text-lg font-medium">Nog geen stands toegewezen</p>
                <p class="text-sm mt-2">Neem contact op met de organisator om stands toegewezen te krijgen.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($mijn_stands as $stand)
                    <div class="border border-gray-200 rounded-lg p-4 hover:border-yellow-400 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <h3 class="font-bold text-gray-800">{{ $stand->nummer }}</h3>
                                <p class="text-sm text-gray-600">{{ $stand->evenement->naam ?? 'Geen event' }}</p>
                            </div>
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full font-medium">
                                Mijn stand
                            </span>
                        </div>
                        
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><span class="font-medium">Locatie:</span> {{ $stand->locatie ?? 'Niet opgegeven' }}</p>
                            <p><span class="font-medium">Grootte:</span> {{ $stand->grootte ?? 'Standaard' }}</p>
                            @if($stand->prijs)
                                <p><span class="font-medium">Prijs:</span> €{{ number_format($stand->prijs, 2) }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Aankomende Evenementen --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">🎪 Aankomende Evenementen</h2>
        
        @if($aankomende_events->isEmpty())
            <div class="text-center py-8 text-gray-500">
                <p>Geen aankomende evenementen gevonden.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($aankomende_events->take(5) as $event)
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex items-center space-x-4">
                            <div class="bg-purple-100 p-2 rounded-lg">
                                <span class="text-2xl">🎪</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $event->naam }}</h4>
                                <p class="text-sm text-gray-600">
                                    📅 {{ \Carbon\Carbon::parse($event->datum)->format('d-m-Y') }}
                                    @if($event->locatie)
                                        • 📍 {{ $event->locatie }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('evenementen.show', $event) }}" 
                           class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-sm font-medium">
                            Bekijk details
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Quick Actions --}}
    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-lg shadow-md p-6 border border-yellow-200">
        <h2 class="text-lg font-bold text-gray-800 mb-4">⚡ Snelle Acties</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('tickets.index') }}" 
               class="flex items-center space-x-3 p-4 bg-white rounded-lg hover:shadow-md transition-shadow">
                <span class="text-3xl">🎟️</span>
                <div>
                    <p class="font-bold text-gray-800">Mijn Tickets</p>
                    <p class="text-sm text-gray-600">Bekijk verkochte tickets</p>
                </div>
            </a>
            
            <a href="{{ route('contactpersonen.index') }}" 
               class="flex items-center space-x-3 p-4 bg-white rounded-lg hover:shadow-md transition-shadow">
                <span class="text-3xl">☎️</span>
                <div>
                    <p class="font-bold text-gray-800">Contactpersonen</p>
                    <p class="text-sm text-gray-600">Beheer contacten</p>
                </div>
            </a>
            
            <a href="{{ route('evenementen.index') }}" 
               class="flex items-center space-x-3 p-4 bg-white rounded-lg hover:shadow-md transition-shadow">
                <span class="text-3xl">🎪</span>
                <div>
                    <p class="font-bold text-gray-800">Evenementen</p>
                    <p class="text-sm text-gray-600">Browse alle events</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
