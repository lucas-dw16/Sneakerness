@extends('layouts.app')

@section('title', '🧢 Verkoper Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Header met verkoper info --}}
    <div class="bg-gradient-to-r from-yellow-500 via-orange-500 to-red-500 rounded-xl shadow-2xl p-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 opacity-10 text-white text-9xl transform rotate-12">🏬</div>
        <div class="relative z-10">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <h1 class="text-4xl font-bold mb-3">👋 Welkom terug, {{ auth()->user()->name }}!</h1>
                    @if($verkoper)
                        <p class="text-yellow-100 text-lg mb-2">{{ $verkoper->naam }}</p>
                        <div class="flex items-center space-x-4 text-sm">
                            <span class="bg-white/20 px-3 py-1 rounded-full">
                                📦 {{ $verkoper->verkoopt_soort }}
                            </span>
                            <span class="bg-white/20 px-3 py-1 rounded-full">
                                🎯 Stand Type {{ $verkoper->stand_type }}
                            </span>
                            @if($verkoper->speciale_status)
                                <span class="bg-yellow-300 text-yellow-900 px-3 py-1 rounded-full font-bold">
                                    ⭐ Partner
                                </span>
                            @endif
                        </div>
                    @else
                        <p class="text-yellow-100">Verkoper Dashboard</p>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-sm text-yellow-100">Vandaag</p>
                    <p class="text-2xl font-bold">{{ now()->format('d M Y') }}</p>
                    <p class="text-sm text-yellow-100">{{ now()->format('H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Placeholder bericht als verkoper nog niet gekoppeld --}}
    @if(isset($placeholder_message))
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-lg shadow-md">
        <div class="flex items-start">
            <span class="text-3xl mr-3">⚠️</span>
            <div>
                <h3 class="text-lg font-bold text-yellow-800 mb-2">Account in behandeling</h3>
                <p class="text-yellow-700">{{ $placeholder_message }}</p>
                <p class="text-sm text-yellow-600 mt-2">Neem contact op met de organisatie via info@sneakerness.nl</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Statistieken Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Mijn Stands --}}
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all hover:-translate-y-1 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-gradient-to-br from-yellow-100 to-orange-100 p-3 rounded-lg">
                    <span class="text-3xl">🏬</span>
                </div>
                @if($verkoper && $mijn_stands->count() > 0)
                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full font-bold">Actief</span>
                @endif
            </div>
            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Mijn Stands</p>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $mijn_stands->count() }}</p>
            <div class="mt-4 flex items-center justify-between">
                <span class="text-sm text-gray-600">{{ $actieve_stands }} verhuurd</span>
                <a href="{{ route('stands.index') }}" class="text-yellow-600 hover:text-yellow-700 text-sm font-bold flex items-center">
                    Bekijk <span class="ml-1">→</span>
                </a>
            </div>
        </div>

        {{-- Contactpersonen --}}
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all hover:-translate-y-1 border-l-4 border-blue-500">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-gradient-to-br from-blue-100 to-indigo-100 p-3 rounded-lg">
                    <span class="text-3xl">📞</span>
                </div>
            </div>
            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Contactpersonen</p>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $contactpersonen_count }}</p>
            <div class="mt-4 flex items-center justify-between">
                <span class="text-sm text-gray-600">Actieve contacten</span>
                <a href="{{ route('contactpersonen.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-bold flex items-center">
                    Beheer <span class="ml-1">→</span>
                </a>
            </div>
        </div>

        {{-- Aankomende Events --}}
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all hover:-translate-y-1 border-l-4 border-purple-500">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-gradient-to-br from-purple-100 to-pink-100 p-3 rounded-lg">
                    <span class="text-3xl">🎪</span>
                </div>
            </div>
            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Aankomende Events</p>
            <p class="text-4xl font-bold text-gray-800 mt-2">{{ $aankomende_events->count() }}</p>
            <div class="mt-4 flex items-center justify-between">
                <span class="text-sm text-gray-600">Volgende maanden</span>
                <a href="{{ route('evenementen.index') }}" class="text-purple-600 hover:text-purple-700 text-sm font-bold flex items-center">
                    Bekijk <span class="ml-1">→</span>
                </a>
            </div>
        </div>

        {{-- Account Status --}}
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all hover:-translate-y-1 border-l-4 border-green-500">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-gradient-to-br from-green-100 to-emerald-100 p-3 rounded-lg">
                    <span class="text-3xl">✅</span>
                </div>
            </div>
            <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Account Status</p>
            <p class="text-2xl font-bold text-green-600 mt-2">
                @if($verkoper && $verkoper->is_actief)
                    Actief
                @else
                    Inactief
                @endif
            </p>
            <div class="mt-4 flex items-center justify-between">
                <span class="text-sm text-gray-600">
                    @if($verkoper && $verkoper->speciale_status)
                        ⭐ Partner Status
                    @else
                        Standaard account
                    @endif
                </span>
            </div>
        </div>
    </div>

    {{-- Mijn Stands Overzicht --}}
    @if($verkoper)
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-yellow-500 to-orange-500 p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-1">🏬 Mijn Stands</h2>
                    <p class="text-yellow-100">Overzicht van jouw toegewezen stands</p>
                </div>
                <div class="bg-white/20 px-4 py-2 rounded-lg">
                    <p class="text-3xl font-bold">{{ $mijn_stands->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            @if($mijn_stands->isEmpty())
                <div class="text-center py-16 text-gray-500">
                    <div class="bg-gray-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-5xl">🏬</span>
                    </div>
                    <p class="text-lg font-medium text-gray-700 mb-2">Nog geen stands toegewezen</p>
                    <p class="text-sm text-gray-600 mb-6">Neem contact op met de organisatie om stands te reserveren voor aankomende evenementen.</p>
                    <a href="{{ route('evenementen.index') }}" class="inline-flex items-center px-6 py-3 bg-yellow-500 text-white font-bold rounded-lg hover:bg-yellow-600 transition">
                        <span class="mr-2">🎪</span> Bekijk evenementen
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($mijn_stands as $stand)
                        <div class="border-2 border-gray-200 rounded-xl p-5 hover:border-yellow-400 hover:shadow-xl transition-all bg-gradient-to-br from-white to-gray-50">
                            <div class="flex items-start justify-between mb-4">
                                <div class="bg-yellow-100 px-3 py-1 rounded-lg">
                                    <p class="text-2xl font-bold text-yellow-700">{{ $stand->nummer }}</p>
                                </div>
                                <span class="px-3 py-1 {{ $stand->verhuurd_status ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }} text-xs rounded-full font-bold">
                                    {{ $stand->verhuurd_status ? '✓ Verhuurd' : 'Beschikbaar' }}
                                </span>
                            </div>
                            
                            <h3 class="font-bold text-gray-800 mb-2 text-lg">
                                {{ $stand->evenement->naam ?? 'Geen evenement' }}
                            </h3>
                            
                            @if($stand->evenement)
                                <p class="text-sm text-gray-600 mb-3">
                                    📅 {{ \Carbon\Carbon::parse($stand->evenement->datum)->format('d M Y') }}
                                </p>
                            @endif
                            
                            <div class="space-y-2 text-sm border-t border-gray-200 pt-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">📍 Locatie:</span>
                                    <span class="font-medium text-gray-800">{{ $stand->locatie ?? '-' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">📏 Grootte:</span>
                                    <span class="font-medium text-gray-800">{{ $stand->grootte ?? 'Standaard' }}</span>
                                </div>
                                @if($stand->prijs)
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">💰 Prijs:</span>
                                        <span class="font-bold text-yellow-600">€{{ number_format($stand->prijs, 2) }}</span>
                                    </div>
                                @endif
                            </div>

                            @if($stand->opmerking)
                                <div class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-3">
                                    <p class="text-xs text-blue-700">
                                        <span class="font-bold">ℹ️ Notitie:</span> {{ Str::limit($stand->opmerking, 100) }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-6 text-center">
                    <a href="{{ route('stands.index') }}" class="inline-flex items-center px-6 py-3 bg-yellow-500 text-white font-bold rounded-lg hover:bg-yellow-600 transition">
                        Bekijk alle stands <span class="ml-2">→</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
    @endif

    {{-- 2-kolom layout voor Evenementen en Profiel --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Aankomende Evenementen --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500 to-pink-500 p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold mb-1">🎪 Aankomende Evenementen</h2>
                        <p class="text-purple-100">Plan je aanwezigheid</p>
                    </div>
                </div>
            </div>
            
            <div class="p-6">
                @if($aankomende_events->isEmpty())
                    <div class="text-center py-12 text-gray-500">
                        <div class="bg-gray-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-4xl">🎪</span>
                        </div>
                        <p class="text-lg font-medium text-gray-700">Geen aankomende evenementen</p>
                        <p class="text-sm text-gray-600 mt-2">Check later weer voor nieuwe events</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($aankomende_events->take(5) as $event)
                            <div class="flex items-start space-x-4 p-4 border-2 border-gray-200 rounded-xl hover:border-purple-400 hover:shadow-lg transition-all bg-gradient-to-r from-white to-purple-50">
                                <div class="bg-gradient-to-br from-purple-100 to-pink-100 p-3 rounded-xl flex-shrink-0">
                                    <span class="text-3xl">🎪</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-gray-800 text-lg mb-1">{{ $event->naam }}</h4>
                                    <div class="space-y-1 text-sm text-gray-600">
                                        <p class="flex items-center">
                                            <span class="mr-2">📅</span>
                                            <span class="font-medium">{{ \Carbon\Carbon::parse($event->datum)->format('d F Y') }}</span>
                                            <span class="ml-2 text-xs bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full">
                                                {{ \Carbon\Carbon::parse($event->datum)->diffForHumans() }}
                                            </span>
                                        </p>
                                        @if($event->locatie)
                                            <p class="flex items-center">
                                                <span class="mr-2">📍</span>
                                                {{ $event->locatie }}
                                            </p>
                                        @endif
                                        @if($event->ticket_prijs)
                                            <p class="flex items-center">
                                                <span class="mr-2">🎟️</span>
                                                Tickets vanaf €{{ number_format($event->ticket_prijs, 2) }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ route('evenementen.show', $event) }}" 
                                   class="flex-shrink-0 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-sm font-bold">
                                    Details →
                                </a>
                            </div>
                        @endforeach
                    </div>
                    
                    @if($aankomende_events->count() > 5)
                        <div class="mt-6 text-center">
                            <a href="{{ route('evenementen.index') }}" class="text-purple-600 hover:text-purple-700 font-bold">
                                Bekijk alle {{ $aankomende_events->count() }} evenementen →
                            </a>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        {{-- Verkoper Profiel Info --}}
        @if($verkoper)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-6 text-white">
                <h2 class="text-xl font-bold mb-1">👤 Jouw Profiel</h2>
                <p class="text-blue-100 text-sm">Verkoper informatie</p>
            </div>
            
            <div class="p-6 space-y-4">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Bedrijfsnaam</p>
                    <p class="font-bold text-gray-800 text-lg">{{ $verkoper->naam }}</p>
                </div>
                
                <div class="border-t border-gray-200 pt-4">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-2">Account Details</p>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Email:</span>
                            <span class="font-medium">{{ auth()->user()->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Verkoop:</span>
                            <span class="font-medium">{{ $verkoper->verkoopt_soort }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Stand Type:</span>
                            <span class="font-bold text-yellow-600">{{ $verkoper->stand_type }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Dagen:</span>
                            <span class="font-medium">{{ $verkoper->dagen }}</span>
                        </div>
                    </div>
                </div>

                @if($verkoper->speciale_status)
                <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border-2 border-yellow-300 rounded-lg p-4">
                    <div class="flex items-center">
                        <span class="text-3xl mr-3">⭐</span>
                        <div>
                            <p class="font-bold text-yellow-800">Partner Status</p>
                            <p class="text-xs text-yellow-700">Speciale voorwaarden actief</p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="border-t border-gray-200 pt-4">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-2">Account Status</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Status:</span>
                        <span class="px-3 py-1 {{ $verkoper->is_actief ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} rounded-full text-xs font-bold">
                            {{ $verkoper->is_actief ? '✓ Actief' : '✗ Inactief' }}
                        </span>
                    </div>
                </div>

                <div class="pt-4">
                    <a href="{{ route('profile.edit') }}" class="block w-full px-4 py-3 bg-blue-600 text-white text-center font-bold rounded-lg hover:bg-blue-700 transition">
                        Profiel Bewerken
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-2 border-yellow-200">
        <div class="bg-gradient-to-r from-yellow-400 to-orange-400 p-5 text-white">
            <h2 class="text-xl font-bold flex items-center">
                <span class="mr-2">⚡</span> Snelle Acties
            </h2>
        </div>
        
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('stands.index') }}" 
               class="group flex flex-col items-center text-center p-6 bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl hover:shadow-lg hover:-translate-y-1 transition-all border-2 border-yellow-200 hover:border-yellow-400">
                <div class="bg-white p-4 rounded-full mb-3 group-hover:scale-110 transition-transform shadow-md">
                    <span class="text-4xl">�</span>
                </div>
                <p class="font-bold text-gray-800 mb-1">Mijn Stands</p>
                <p class="text-xs text-gray-600">Beheer je standplaatsen</p>
            </a>
            
            <a href="{{ route('contactpersonen.index') }}" 
               class="group flex flex-col items-center text-center p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl hover:shadow-lg hover:-translate-y-1 transition-all border-2 border-blue-200 hover:border-blue-400">
                <div class="bg-white p-4 rounded-full mb-3 group-hover:scale-110 transition-transform shadow-md">
                    <span class="text-4xl">📞</span>
                </div>
                <p class="font-bold text-gray-800 mb-1">Contacten</p>
                <p class="text-xs text-gray-600">Beheer contactpersonen</p>
            </a>
            
            <a href="{{ route('evenementen.index') }}" 
               class="group flex flex-col items-center text-center p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl hover:shadow-lg hover:-translate-y-1 transition-all border-2 border-purple-200 hover:border-purple-400">
                <div class="bg-white p-4 rounded-full mb-3 group-hover:scale-110 transition-transform shadow-md">
                    <span class="text-4xl">🎪</span>
                </div>
                <p class="font-bold text-gray-800 mb-1">Evenementen</p>
                <p class="text-xs text-gray-600">Browse alle events</p>
            </a>
            
            <a href="{{ route('profile.edit') }}" 
               class="group flex flex-col items-center text-center p-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl hover:shadow-lg hover:-translate-y-1 transition-all border-2 border-green-200 hover:border-green-400">
                <div class="bg-white p-4 rounded-full mb-3 group-hover:scale-110 transition-transform shadow-md">
                    <span class="text-4xl">⚙️</span>
                </div>
                <p class="font-bold text-gray-800 mb-1">Instellingen</p>
                <p class="text-xs text-gray-600">Profiel bewerken</p>
            </a>
        </div>
    </div>

    {{-- Help & Support Section --}}
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl shadow-lg p-8 text-white">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <h3 class="text-2xl font-bold mb-2">💡 Hulp Nodig?</h3>
                <p class="text-blue-100 mb-4">Ons team staat klaar om je te helpen met al je vragen.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="mailto:info@sneakerness.nl" class="inline-flex items-center px-4 py-2 bg-white text-blue-600 rounded-lg hover:bg-blue-50 transition font-medium text-sm">
                        <span class="mr-2">📧</span> Email Support
                    </a>
                    <a href="tel:+31612345678" class="inline-flex items-center px-4 py-2 bg-white/20 text-white rounded-lg hover:bg-white/30 transition font-medium text-sm">
                        <span class="mr-2">📞</span> Bel ons
                    </a>
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="bg-white/20 p-4 rounded-full">
                    <span class="text-6xl">🤝</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
