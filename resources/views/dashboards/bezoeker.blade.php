@extends('layouts.app')

@section('title', '🎟️ Bezoeker Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Welkomst Header --}}
    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 rounded-lg shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Welkom terug, {{ auth()->user()->name }} 👋</h1>
        <p class="text-blue-100">Ontdek evenementen, beheer je tickets en profiel</p>
    </div>

    {{-- Snelle Links --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('events.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition-all transform hover:-translate-y-1">
            <div class="flex items-center space-x-4">
                <div class="bg-purple-100 p-4 rounded-full">
                    <span class="text-3xl">🎪</span>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-lg">Bekijk Evenementen</p>
                    <p class="text-sm text-gray-600">Ontdek aankomende events</p>
                </div>
            </div>
        </a>

        <a href="{{ route('tickets.my-tickets') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition-all transform hover:-translate-y-1">
            <div class="flex items-center space-x-4">
                <div class="bg-green-100 p-4 rounded-full">
                    <span class="text-3xl">🎟️</span>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-lg">Mijn Tickets</p>
                    <p class="text-sm text-gray-600">{{ $totaal_tickets }} ticket(s)</p>
                </div>
            </div>
        </a>

        <a href="{{ route('profile.edit') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition-all transform hover:-translate-y-1">
            <div class="flex items-center space-x-4">
                <div class="bg-blue-100 p-4 rounded-full">
                    <span class="text-3xl">👤</span>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-lg">Profiel Bijwerken</p>
                    <p class="text-sm text-gray-600">Beheer je gegevens</p>
                </div>
            </div>
        </a>
    </div>

    {{-- Statistieken Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Aantal Gekochte Tickets --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-500 text-sm font-medium">🧾 Gekochte Tickets</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totaal_tickets }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <span class="text-3xl">🎟️</span>
                </div>
            </div>
            <p class="text-sm text-gray-600">Totaal aantal tickets in je bezit</p>
        </div>

        {{-- Eerstvolgende Evenement --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-500 text-sm font-medium">🎟️ Eerstvolgende Event</p>
                    @if($eerstvolgende_event && $eerstvolgende_event->evenement)
                        <p class="text-lg font-bold text-gray-800 mt-2">{{ $eerstvolgende_event->evenement->naam }}</p>
                        <p class="text-xs text-gray-600">{{ \Carbon\Carbon::parse($eerstvolgende_event->evenement->datum)->format('d-m-Y') }}</p>
                    @else
                        <p class="text-lg font-bold text-gray-400 mt-2">Geen events</p>
                    @endif
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <span class="text-3xl">🎪</span>
                </div>
            </div>
        </div>

        {{-- Laatste Aankoop --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-500 text-sm font-medium">⏰ Laatste Aankoop</p>
                    @if($laatste_aankoop)
                        <p class="text-lg font-bold text-gray-800 mt-2">{{ $laatste_aankoop->datum_aangemaakt->diffForHumans() }}</p>
                        <p class="text-xs text-gray-600">{{ $laatste_aankoop->evenement->naam ?? 'Event verwijderd' }}</p>
                    @else
                        <p class="text-lg font-bold text-gray-400 mt-2">Nog geen aankopen</p>
                    @endif
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <span class="text-3xl">📅</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Mijn Tickets --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">🎟️ Mijn Tickets ({{ $totaal_tickets }})</h2>
        </div>
        
        @if($mijn_tickets->isEmpty())
            <div class="text-center py-12 text-gray-500">
                <span class="text-6xl mb-4 block">🎟️</span>
                <p class="text-lg font-medium">Nog geen tickets gekocht</p>
                <p class="text-sm mt-2">Blader door evenementen en koop je eerste tickets!</p>
                <a href="{{ route('events.index') }}" 
                   class="inline-block mt-4 px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium">
                    Bekijk Evenementen
                </a>
            </div>
        @else
            <div class="space-y-3">
                @foreach($mijn_tickets as $ticket)
                    <div class="flex items-center justify-between p-4 border-l-4 
                                {{ \Carbon\Carbon::parse($ticket->evenement->datum ?? now())->isFuture() ? 'border-green-500 bg-green-50' : 'border-gray-300 bg-gray-50' }}
                                rounded-lg hover:shadow-md transition-all">
                        <div class="flex items-center space-x-4">
                            <div class="bg-white p-3 rounded-lg shadow-sm">
                                <span class="text-3xl">
                                    @if(\Carbon\Carbon::parse($ticket->evenement->datum ?? now())->isFuture())
                                        🎟️
                                    @else
                                        ✅
                                    @endif
                                </span>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $ticket->evenement->naam ?? 'Evenement verwijderd' }}</h4>
                                <p class="text-sm text-gray-600">
                                    📅 Gekocht: {{ \Carbon\Carbon::parse($ticket->datum_aangemaakt)->format('d-m-Y H:i') }}
                                    @if($ticket->evenement && $ticket->evenement->datum)
                                        <br>🎪 Event datum: {{ \Carbon\Carbon::parse($ticket->evenement->datum)->format('d-m-Y') }}
                                    @endif
                                </p>
                                @if($ticket->prijs && $ticket->aantal)
                                    <p class="text-sm font-medium text-gray-700 mt-1">
                                        💰 {{ $ticket->aantal }}x €{{ number_format($ticket->prijs, 2) }} = €{{ number_format($ticket->totaal_prijs, 2) }}
                                    </p>
                                @endif
                                <p class="text-xs mt-1">
                                    <span class="px-2 py-1 rounded-full font-medium
                                        {{ $ticket->status_badge_color === 'yellow' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $ticket->status_badge_color === 'green' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $ticket->status_badge_color === 'blue' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $ticket->status_badge_color === 'red' ? 'bg-red-100 text-red-800' : '' }}">
                                        {{ $ticket->status_label }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            @if($ticket->evenement && \Carbon\Carbon::parse($ticket->evenement->datum)->isFuture())
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">
                                    Aankomend
                                </span>
                            @else
                                <span class="px-3 py-1 bg-gray-200 text-gray-700 text-xs rounded-full font-medium">
                                    Afgelopen
                                </span>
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
                <p>Geen aankomende evenementen beschikbaar.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($aankomende_events as $event)
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex items-center space-x-4">
                            <div class="bg-purple-100 p-3 rounded-lg">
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
                        <span class="px-3 py-1 bg-purple-100 text-purple-800 text-xs rounded-full font-medium">
                            Aankomend
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Tips & Info --}}
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg shadow-md p-6 border border-blue-200">
        <h2 class="text-lg font-bold text-gray-800 mb-4">💡 Hoe werkt het?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="flex items-start space-x-3 p-4 bg-white rounded-lg">
                <span class="text-2xl">�</span>
                <div>
                    <p class="font-bold text-gray-800">1. Kies Event</p>
                    <p class="text-sm text-gray-600">Blader door evenementen en bekijk de prijzen per ticket</p>
                </div>
            </div>
            
            <div class="flex items-start space-x-3 p-4 bg-white rounded-lg">
                <span class="text-2xl">💳</span>
                <div>
                    <p class="font-bold text-gray-800">2. Koop Direct</p>
                    <p class="text-sm text-gray-600">Selecteer aantal tickets en betaal direct - geen wachttijd!</p>
                </div>
            </div>
            
            <div class="flex items-start space-x-3 p-4 bg-white rounded-lg">
                <span class="text-2xl">✅</span>
                <div>
                    <p class="font-bold text-gray-800">3. Ontvang Tickets</p>
                    <p class="text-sm text-gray-600">Je tickets zijn direct actief en je ontvangt een bevestiging per email</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
