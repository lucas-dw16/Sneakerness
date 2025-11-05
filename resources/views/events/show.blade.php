@extends('layouts.app')

@section('title', $evenement->naam)

@section('content')
<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <nav class="flex text-sm text-gray-600">
        <a href="{{ route('dashboard') }}" class="hover:text-purple-600">Dashboard</a>
        <span class="mx-2">/</span>
        <a href="{{ route('events.index') }}" class="hover:text-purple-600">Evenementen</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">{{ $evenement->naam }}</span>
    </nav>

    {{-- Event Header --}}
    <div class="bg-gradient-to-r from-purple-500 to-indigo-500 rounded-lg shadow-lg p-8 text-white">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center space-x-3 mb-4">
                    <span class="text-5xl">🎪</span>
                    @if(\Carbon\Carbon::parse($evenement->datum)->isFuture())
                        <span class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white text-sm rounded-full font-medium">
                            ✓ Aankomend Evenement
                        </span>
                    @else
                        <span class="px-4 py-2 bg-gray-600/50 backdrop-blur-sm text-white text-sm rounded-full font-medium">
                            Afgelopen
                        </span>
                    @endif
                </div>
                <h1 class="text-4xl font-bold mb-3">{{ $evenement->naam }}</h1>
                <div class="flex items-center space-x-4 text-purple-100">
                    <div class="flex items-center">
                        <span class="mr-2">📅</span>
                        <span class="font-medium">{{ \Carbon\Carbon::parse($evenement->datum)->format('d-m-Y') }}</span>
                    </div>
                    @if($evenement->locatie)
                        <div class="flex items-center">
                            <span class="mr-2">📍</span>
                            <span>{{ $evenement->locatie }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Event Details --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Beschrijving --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">📋 Over dit evenement</h2>
                @if($evenement->opmerking)
                    <p class="text-gray-700 whitespace-pre-line">{{ $evenement->opmerking }}</p>
                @else
                    <p class="text-gray-500 italic">Geen beschrijving beschikbaar.</p>
                @endif
            </div>

            {{-- Event Info --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">ℹ️ Evenement Informatie</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-3 p-4 bg-gray-50 rounded-lg">
                        <span class="text-2xl">📅</span>
                        <div>
                            <p class="font-semibold text-gray-800">Datum</p>
                            <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($evenement->datum)->format('l, d-m-Y') }}</p>
                        </div>
                    </div>

                    @if($evenement->locatie)
                        <div class="flex items-start space-x-3 p-4 bg-gray-50 rounded-lg">
                            <span class="text-2xl">📍</span>
                            <div>
                                <p class="font-semibold text-gray-800">Locatie</p>
                                <p class="text-sm text-gray-600">{{ $evenement->locatie }}</p>
                            </div>
                        </div>
                    @endif

                    @if($evenement->aantal_tickets_per_tijdslot)
                        <div class="flex items-start space-x-3 p-4 bg-gray-50 rounded-lg">
                            <span class="text-2xl">🎟️</span>
                            <div>
                                <p class="font-semibold text-gray-800">Tickets per tijdslot</p>
                                <p class="text-sm text-gray-600">Max. {{ $evenement->aantal_tickets_per_tijdslot }} beschikbaar</p>
                            </div>
                        </div>
                    @endif

                    @if($evenement->beschikbare_stands)
                        <div class="flex items-start space-x-3 p-4 bg-gray-50 rounded-lg">
                            <span class="text-2xl">🏬</span>
                            <div>
                                <p class="font-semibold text-gray-800">Stands</p>
                                <p class="text-sm text-gray-600">{{ $evenement->beschikbare_stands }} beschikbaar voor verkopers</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar: Ticket Kopen --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">🎟️ Tickets Kopen</h2>

                @if(\Carbon\Carbon::parse($evenement->datum)->isPast())
                    <div class="bg-gray-100 border border-gray-300 rounded-lg p-6 text-center">
                        <span class="text-4xl mb-3 block">⏰</span>
                        <p class="text-gray-700 font-medium">Dit evenement is afgelopen</p>
                        <p class="text-sm text-gray-600 mt-2">Tickets zijn niet meer beschikbaar</p>
                    </div>
                @else
                    {{-- Ticket statistieken --}}
                    <div class="mb-6 space-y-2">
                        <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">🎟️ Verkocht</span>
                            <span class="text-lg font-bold text-blue-600">{{ $verkochte_tickets }}</span>
                        </div>

                        @if($beschikbare_tickets !== null)
                            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                <span class="text-sm font-medium text-gray-700">✅ Beschikbaar</span>
                                <span class="text-lg font-bold text-green-600">{{ $beschikbare_tickets }}</span>
                            </div>
                        @else
                            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                <span class="text-sm font-medium text-gray-700">✅ Beschikbaar</span>
                                <span class="text-lg font-bold text-green-600">Onbeperkt</span>
                            </div>
                        @endif
                    </div>

                    @auth
                        @if(auth()->user()->isBezoeker())
                            {{-- Ticket Koop Formulier --}}
                            <form action="{{ route('payment.checkout', $evenement) }}" method="GET" class="space-y-4">
                                {{-- Prijs per ticket --}}
                                <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-lg p-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-gray-700">Prijs per ticket</span>
                                        <span class="text-2xl font-bold text-green-600">€{{ number_format($evenement->ticket_prijs, 2, ',', '.') }}</span>
                                    </div>
                                </div>

                                <div>
                                    <label for="aantal" class="block text-sm font-medium text-gray-700 mb-2">Aantal tickets *</label>
                                    <input type="number" id="aantal" name="aantal" min="1" max="10" value="1" required
                                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                                        onchange="updateTotal()">
                                </div>

                                {{-- Totaalprijs berekening --}}
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-gray-700">Totaal te betalen</span>
                                        <span id="totaal_prijs" class="text-2xl font-bold text-blue-600">€{{ number_format($evenement->ticket_prijs, 2, ',', '.') }}</span>
                                    </div>
                                </div>

                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <p class="text-sm text-yellow-800 font-medium mb-1">💡 Let op</p>
                                    <p class="text-xs text-yellow-700">Na betaling ontvang je direct een bevestiging per email met je tickets.</p>
                                </div>

                                <button type="submit" 
                                    class="w-full px-6 py-3 bg-purple-600 text-white font-bold rounded-lg hover:bg-purple-700 transition-colors shadow-lg">
                                    💳 Naar Betaling →
                                </button>
                            </form>

                            <script>
                                function updateTotal() {
                                    const aantal = document.getElementById('aantal').value || 1;
                                    const prijsPerTicket = {{ $evenement->ticket_prijs }};
                                    const totaal = aantal * prijsPerTicket;
                                    document.getElementById('totaal_prijs').innerText = '€' + totaal.toFixed(2).replace('.', ',');
                                }
                            </script>
                        @else
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
                                <p class="text-sm text-yellow-800">Je moet ingelogd zijn als bezoeker om tickets te kopen.</p>
                            </div>
                        @endif
                    @else
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                            <p class="text-sm text-blue-800 font-medium mb-3">Log in om tickets te kopen</p>
                            <a href="{{ route('login') }}" 
                               class="inline-block px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                Inloggen
                            </a>
                        </div>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
