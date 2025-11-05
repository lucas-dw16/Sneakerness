@extends('layouts.app')

@section('title', 'Evenement Bewerken')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('evenementen.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 mb-4">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Terug naar overzicht
        </a>
        
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Evenement Bewerken</h1>
                <p class="mt-2 text-sm text-gray-600">Wijzig de gegevens van {{ $evenement->naam }}</p>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $evenement->is_actief ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $evenement->is_actief ? 'Actief' : 'Inactief' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white">Evenement Gegevens</h2>
        </div>

        {{-- Form --}}
        <form action="{{ route('evenementen.update', $evenement) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                {{-- Basis Informatie --}}
                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <div class="flex items-center text-blue-900 font-semibold mb-4">
                        <span class="bg-blue-200 rounded-full p-2 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        Evenement Informatie
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label for="naam" class="block text-sm font-medium text-gray-700 mb-1">
                                Evenement Naam *
                            </label>
                            <input 
                                type="text" 
                                id="naam" 
                                name="naam" 
                                value="{{ old('naam', $evenement->naam) }}" 
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('naam') border-red-500 @enderror"
                            >
                            @error('naam')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="datum" class="block text-sm font-medium text-gray-700 mb-1">
                                Datum *
                            </label>
                            <input 
                                type="date" 
                                id="datum" 
                                name="datum" 
                                value="{{ old('datum', $evenement->datum) }}" 
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('datum') border-red-500 @enderror"
                            >
                            @error('datum')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="locatie" class="block text-sm font-medium text-gray-700 mb-1">
                                Locatie *
                            </label>
                            <input 
                                type="text" 
                                id="locatie" 
                                name="locatie" 
                                value="{{ old('locatie', $evenement->locatie) }}" 
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('locatie') border-red-500 @enderror"
                            >
                            @error('locatie')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Capaciteit --}}
                <div class="bg-purple-50 rounded-lg p-4 border border-purple-200">
                    <div class="flex items-center text-purple-900 font-semibold mb-4">
                        <span class="bg-purple-200 rounded-full p-2 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </span>
                        Capaciteit & Beschikbaarheid
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="aantal_tickets_per_tijdslot" class="block text-sm font-medium text-gray-700 mb-1">
                                Tickets per Tijdslot *
                            </label>
                            <input 
                                type="number" 
                                id="aantal_tickets_per_tijdslot" 
                                name="aantal_tickets_per_tijdslot" 
                                value="{{ old('aantal_tickets_per_tijdslot', $evenement->aantal_tickets_per_tijdslot) }}" 
                                required 
                                min="1"
                                class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500 @error('aantal_tickets_per_tijdslot') border-red-500 @enderror"
                            >
                            @error('aantal_tickets_per_tijdslot')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="beschikbare_stands" class="block text-sm font-medium text-gray-700 mb-1">
                                Beschikbare Stands *
                            </label>
                            <input 
                                type="number" 
                                id="beschikbare_stands" 
                                name="beschikbare_stands" 
                                value="{{ old('beschikbare_stands', $evenement->beschikbare_stands) }}" 
                                required 
                                min="0"
                                class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500 @error('beschikbare_stands') border-red-500 @enderror"
                            >
                            @error('beschikbare_stands')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                    <div class="flex items-center text-green-900 font-semibold mb-4">
                        <span class="bg-green-200 rounded-full p-2 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        Status
                    </div>

                    <div>
                        <label for="is_actief" class="block text-sm font-medium text-gray-700 mb-1">
                            Evenement Status
                        </label>
                        <select 
                            id="is_actief" 
                            name="is_actief"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >
                            <option value="1" {{ old('is_actief', $evenement->is_actief) == 1 ? 'selected' : '' }}>Actief</option>
                            <option value="0" {{ old('is_actief', $evenement->is_actief) == 0 ? 'selected' : '' }}>Inactief</option>
                        </select>
                        <p class="mt-1 text-xs text-gray-500">
                            Inactieve evenementen worden niet getoond in de openbare lijst
                        </p>
                    </div>
                </div>

                {{-- Notities --}}
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <div class="flex items-center text-gray-900 font-semibold mb-4">
                        <span class="bg-gray-200 rounded-full p-2 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                        </span>
                        Notities (Optioneel)
                    </div>

                    <div>
                        <label for="opmerking" class="block text-sm font-medium text-gray-700 mb-1">
                            Opmerking
                        </label>
                        <textarea 
                            id="opmerking" 
                            name="opmerking" 
                            rows="4"
                            class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                            placeholder="Voeg eventuele notities of bijzonderheden toe..."
                        >{{ old('opmerking', $evenement->opmerking) }}</textarea>
                        @error('opmerking')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Metadata --}}
                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600">Aangemaakt op:</span>
                            <p class="font-medium text-gray-900">{{ $evenement->datum_aangemaakt->format('d-m-Y H:i') }}</p>
                        </div>
                        <div>
                            <span class="text-gray-600">Laatst gewijzigd:</span>
                            <p class="font-medium text-gray-900">{{ $evenement->datum_gewijzigd->format('d-m-Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('evenementen.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition">
                    Annuleren
                </a>
                
                <button type="submit" class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Wijzigingen Opslaan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
