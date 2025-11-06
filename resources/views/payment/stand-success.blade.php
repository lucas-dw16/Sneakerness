@extends('layouts.app')

@section('title', '✅ Stand Gereserveerd!')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Success Header --}}
    <div class="bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl shadow-2xl p-12 text-white text-center">
        <div class="bg-white/20 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-6xl">✅</span>
        </div>
        <h1 class="text-4xl font-bold mb-3">Stand Succesvol Gereserveerd!</h1>
        <p class="text-xl text-green-100">Betaling voltooid - je stand is nu van jou</p>
    </div>

    {{-- Stand Details --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800 flex items-center">
                <span class="mr-2">🏬</span> Reserveringsgegevens
            </h2>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Left Column --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Stand Nummer</p>
                        <p class="text-2xl font-bold text-green-600">{{ $stand->nummer ?? 'Stand #' . $stand->id }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Evenement</p>
                        <p class="text-lg font-bold text-gray-800">{{ $stand->evenement->naam ?? 'Evenement' }}</p>
                        @if($stand->evenement)
                            <p class="text-sm text-gray-600 mt-1">
                                📅 {{ \Carbon\Carbon::parse($stand->evenement->datum)->format('d F Y') }}
                            </p>
                            @if($stand->evenement->locatie)
                                <p class="text-sm text-gray-600">
                                    📍 {{ $stand->evenement->locatie }}
                                </p>
                            @endif
                        @endif
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Verkoper</p>
                        <p class="font-bold text-gray-800">{{ $stand->verkoper->naam }}</p>
                        <p class="text-sm text-gray-600">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                {{-- Right Column --}}
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Stand Type</p>
                        <p class="text-xl font-bold text-gray-800">{{ $stand->stand_type }}</p>
                    </div>

                    @if($stand->locatie)
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Locatie op Terrein</p>
                            <p class="font-medium text-gray-800">{{ $stand->locatie }}</p>
                        </div>
                    @endif

                    @if($stand->grootte)
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Grootte</p>
                            <p class="font-medium text-gray-800">{{ $stand->grootte }}</p>
                        </div>
                    @endif

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Betaald Bedrag</p>
                        <p class="text-3xl font-bold text-green-600">€{{ number_format($stand->prijs, 2) }}</p>
                        <p class="text-xs text-gray-500 mt-1">BTW inbegrepen</p>
                    </div>
                </div>
            </div>

            {{-- Reservation Notice --}}
            <div class="mt-6 bg-green-50 border-2 border-green-200 rounded-lg p-4">
                <div class="flex items-start">
                    <span class="text-3xl mr-3">✅</span>
                    <div>
                        <h3 class="font-bold text-green-900 mb-1">Reservering Bevestigd</h3>
                        <p class="text-sm text-green-700">
                            Deze stand is nu officieel gereserveerd op jouw naam. Je ontvangt binnen enkele minuten een 
                            bevestigingsmail met alle details en verdere instructies.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Next Steps --}}
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
            <span class="mr-2">📋</span> Volgende Stappen
        </h3>

        <div class="space-y-4">
            <div class="flex items-start">
                <div class="bg-green-100 text-green-700 w-8 h-8 rounded-full flex items-center justify-center font-bold mr-4 flex-shrink-0">
                    1
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-1">Check je email</h4>
                    <p class="text-gray-600 text-sm">
                        Je ontvangt een bevestigingsmail met een overzicht van je reservering en betalingsbewijs.
                    </p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="bg-green-100 text-green-700 w-8 h-8 rounded-full flex items-center justify-center font-bold mr-4 flex-shrink-0">
                    2
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-1">Bekijk je dashboard</h4>
                    <p class="text-gray-600 text-sm">
                        Je gereserveerde stand is nu zichtbaar in je verkoper dashboard onder "Mijn Stands".
                    </p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="bg-green-100 text-green-700 w-8 h-8 rounded-full flex items-center justify-center font-bold mr-4 flex-shrink-0">
                    3
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-1">Contact organisatie</h4>
                    <p class="text-gray-600 text-sm">
                        Voor verdere details over opbouw, inrichting en leveranciers kun je contact opnemen met de organisatie.
                    </p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="bg-green-100 text-green-700 w-8 h-8 rounded-full flex items-center justify-center font-bold mr-4 flex-shrink-0">
                    4
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-1">Bereid je voor</h4>
                    <p class="text-gray-600 text-sm">
                        Zorg dat je voorraad, materialen en personeel op tijd geregeld zijn voor het evenement.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="{{ route('dashboard') }}" 
           class="block px-6 py-4 bg-green-600 text-white text-center font-bold rounded-xl hover:bg-green-700 transition shadow-lg hover:shadow-xl">
            🏠 Ga naar Dashboard
        </a>
        
        <a href="{{ route('stands.beschikbaar') }}" 
           class="block px-6 py-4 bg-gray-100 text-gray-700 text-center font-bold rounded-xl hover:bg-gray-200 transition">
            🏬 Meer Stands Bekijken
        </a>
    </div>

    {{-- Support Section --}}
    <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6">
        <div class="flex items-start">
            <span class="text-3xl mr-4">💡</span>
            <div>
                <h4 class="font-bold text-blue-900 text-lg mb-2">Hulp Nodig?</h4>
                <p class="text-blue-700 mb-3">
                    Heb je vragen over je reservering of het evenement? Ons team staat voor je klaar!
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="mailto:info@sneakerness.nl" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                        <span class="mr-2">📧</span> Email Support
                    </a>
                    <a href="tel:+31612345678" class="inline-flex items-center px-4 py-2 bg-white text-blue-600 border-2 border-blue-600 rounded-lg hover:bg-blue-50 transition text-sm font-medium">
                        <span class="mr-2">📞</span> Bel Ons
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
