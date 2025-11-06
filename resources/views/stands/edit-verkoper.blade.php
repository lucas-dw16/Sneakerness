@extends('layouts.app')

@section('title', 'Mijn Stand Wijzigen')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center" role="alert">
            <svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center" role="alert">
            <svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(session('warning'))
        <div class="mb-6 bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg flex items-center" role="alert">
            <svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <span>{{ session('warning') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6">
            <h2 class="text-2xl font-bold text-white">Mijn Stand Wijzigen</h2>
            <p class="text-indigo-100 mt-1">Pas je stand informatie aan</p>
        </div>

        <form action="{{ route('stands.update', $stand) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            {{-- Stand Informatie (Read-only) --}}
            <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                <h3 class="font-semibold text-gray-900 mb-3">📋 Stand Informatie</h3>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Evenement</label>
                        <p class="text-gray-900 font-semibold">{{ $stand->evenement->naam ?? 'Onbekend' }}</p>
                        <p class="text-xs text-gray-500">{{ $stand->evenement ? \Carbon\Carbon::parse($stand->evenement->datum)->format('d-m-Y') : '' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Stand Type</label>
                        <p class="text-gray-900 font-semibold">Type {{ $stand->stand_type }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Prijs</label>
                        <p class="text-gray-900 font-semibold">€ {{ number_format($stand->prijs, 2, ',', '.') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Status</label>
                        <p class="text-gray-900 font-semibold">
                            @if($stand->verhuurd_status)
                                <span class="text-green-600">✓ Verhuurd</span>
                            @else
                                <span class="text-gray-500">Beschikbaar</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- Opmerking (Editable) --}}
            <div>
                <label for="opmerking" class="block text-sm font-medium text-gray-700 mb-2">
                    💬 Opmerkingen
                    <span class="text-gray-500 font-normal">(optioneel)</span>
                </label>
                <textarea 
                    id="opmerking" 
                    name="opmerking" 
                    rows="6"
                    placeholder="Voeg hier eventuele opmerkingen of wensen toe over je stand..."
                    class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                >{{ old('opmerking', $stand->opmerking) }}</textarea>
                <p class="mt-1 text-sm text-gray-500">
                    Gebruik dit veld voor speciale verzoeken, voorkeuren voor standlocatie, of andere relevante informatie.
                </p>
                @error('opmerking')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Waarschuwing als event bijna begint of al bezig is --}}
            @if($stand->evenement && $stand->evenement->isAfgelopen())
                <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg">
                    <div class="flex">
                        <svg class="w-6 h-6 text-red-600 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-red-800">Evenement afgelopen</p>
                            <p class="text-sm text-red-700 mt-1">
                                Dit evenement is al afgelopen. Je kunt geen wijzigingen meer aanbrengen.
                                Als je toch iets wilt wijzigen, neem dan contact op met de organisatie.
                            </p>
                        </div>
                    </div>
                </div>
            @elseif($stand->evenement && $stand->evenement->isBinnen24Uur())
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg">
                    <div class="flex">
                        <svg class="w-6 h-6 text-yellow-600 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-yellow-800">Let op!</p>
                            <p class="text-sm text-yellow-700 mt-1">
                                Het evenement begint binnen 24 uur. Je kunt geen wijzigingen meer aanbrengen.
                                Als je toch iets wilt wijzigen, neem dan contact op met de organisatie.
                            </p>
                        </div>
                    </div>
                </div>
            @elseif($stand->evenement && !$stand->evenement->isAfgelopen())
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-lg">
                    <div class="flex">
                        <svg class="w-6 h-6 text-blue-600 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="font-semibold text-blue-800">Informatie</p>
                            <p class="text-sm text-blue-700 mt-1">
                                Je kunt je stand nog wijzigen tot 24 uur voor het evenement.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Action Buttons - ALTIJD ZICHTBAAR --}}
            <div class="flex gap-3 pt-4 border-t border-gray-200">
                <a 
                    href="{{ route('stands.index') }}" 
                    class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Annuleren
                </a>
                <button 
                    type="submit" 
                    class="flex-1 inline-flex justify-center items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-lg transition"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Wijzigingen Opslaan
                </button>
            </div>
        </form>
    </div>

    {{-- Info Box --}}
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex">
            <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-sm text-blue-800">
                <p class="font-semibold mb-1">ℹ️ Wat kun je wijzigen?</p>
                <ul class="list-disc list-inside space-y-1 text-blue-700">
                    <li>Je kunt alleen je <strong>opmerkingen</strong> wijzigen</li>
                    <li>Stand type, prijs en evenement kunnen niet gewijzigd worden</li>
                    <li>Na de startdatum van het evenement zijn geen wijzigingen meer mogelijk</li>
                    <li>Voor andere wijzigingen, neem contact op met de organisatie</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
