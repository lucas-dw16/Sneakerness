@extends('layouts.app')

@section('title', 'Contactpersoon Details')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Contactpersoon Info Card --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-teal-500 to-cyan-600 p-6">
                    <h2 class="text-2xl font-bold text-white">{{ $contactpersoon->naam }}</h2>
                    <p class="text-teal-100 mt-1">Contactpersoon Details</p>
                </div>

                <div class="p-6 space-y-4">
                    {{-- Email --}}
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">E-mailadres</p>
                            <a href="mailto:{{ $contactpersoon->email }}" class="text-base font-semibold text-teal-600 hover:text-teal-700">
                                {{ $contactpersoon->email }}
                            </a>
                        </div>
                    </div>

                    {{-- Telefoonnummer --}}
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Telefoonnummer</p>
                            <a href="tel:{{ $contactpersoon->telefoonnummer }}" class="text-base font-semibold text-gray-900 hover:text-teal-600">
                                {{ $contactpersoon->telefoonnummer }}
                            </a>
                        </div>
                    </div>

                    {{-- Functie --}}
                    @if($contactpersoon->functie)
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Functie</p>
                            <p class="text-base font-semibold text-gray-900">{{ $contactpersoon->functie }}</p>
                        </div>
                    </div>
                    @endif

                    {{-- Status --}}
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Status</p>
                            @if($contactpersoon->is_actief)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                    <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                                    Actief
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-800">
                                    <span class="w-2 h-2 bg-gray-600 rounded-full mr-2"></span>
                                    Inactief
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Opmerking --}}
                    @if($contactpersoon->opmerking)
                    <div class="pt-4 border-t">
                        <p class="text-sm font-medium text-gray-500 mb-2">Opmerking</p>
                        <p class="text-gray-700">{{ $contactpersoon->opmerking }}</p>
                    </div>
                    @endif

                    {{-- Actions --}}
                    <div class="flex gap-3 pt-4 border-t">
                        <a href="{{ route('contactpersonen.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                            Terug
                        </a>
                        @if(auth()->user()->isOrganisator())
                        <a href="{{ route('contactpersonen.edit', $contactpersoon) }}" class="px-4 py-2 bg-teal-600 text-white font-semibold rounded-lg hover:bg-teal-700 transition">
                            Bewerken
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Gekoppelde Verkopers Card --}}
        @if(auth()->user()->isOrganisator())
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-indigo-600 p-4">
                    <h3 class="text-lg font-bold text-white">Gekoppelde Verkopers</h3>
                </div>

                <div class="p-4">
                    {{-- Gekoppelde Verkopers Lijst --}}
                    @php
                        $gekoppeldeVerkopers = $contactpersoon->verkopers()->wherePivot('is_actief', true)->get();
                    @endphp

                    {{-- Gekoppelde Verkopers Lijst --}}
                    @if($gekoppeldeVerkopers->count() > 0)
                        <div class="space-y-2 mb-4">
                            @foreach($gekoppeldeVerkopers as $verkoper)
                            <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded-full bg-purple-600 flex items-center justify-center text-white font-bold text-xs">
                                        {{ strtoupper(substr($verkoper->naam, 0, 2)) }}
                                    </div>
                                    <span class="ml-2 text-sm font-medium text-gray-900">{{ $verkoper->naam }}</span>
                                </div>
                                
                                {{-- Ontkoppel Button --}}
                                <div x-data="{ 
                                    submitForm() {
                                        document.getElementById('unlink-form-{{ $verkoper->id }}').submit();
                                    }
                                }"
                                @confirmed-unlink-verkoper-{{ $verkoper->id }}.window="submitForm()">
                                    <button
                                        type="button"
                                        @click="$dispatch('open-confirm', 'unlink-verkoper-{{ $verkoper->id }}')"
                                        class="text-red-600 hover:text-red-700 text-xs font-medium"
                                    >
                                        Ontkoppel
                                    </button>

                                    <x-confirm-dialog 
                                        trigger="unlink-verkoper-{{ $verkoper->id }}"
                                        title="Verkoper Ontkoppelen"
                                        message="Weet je zeker dat je '{{ $verkoper->naam }}' wilt ontkoppelen?"
                                        confirmText="Ja, Ontkoppel"
                                        cancelText="Annuleren"
                                        confirmColor="red"
                                        icon="warning"
                                    />

                                    <form 
                                        id="unlink-form-{{ $verkoper->id }}" 
                                        action="{{ route('contactpersonen.ontkoppel-verkoper', [$contactpersoon, $verkoper]) }}" 
                                        method="POST" 
                                        style="display: none;"
                                    >
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 mb-4 text-center py-4">Geen verkopers gekoppeld</p>
                    @endif

                    {{-- Koppel Alles Los Button - ALTIJD ZICHTBAAR --}}
                    <div class="mb-4" x-data="{ 
                        submitForm() {
                            document.getElementById('unlink-all-form').submit();
                        }
                    }"
                    @confirmed-unlink-all.window="submitForm()">
                        <button
                            type="button"
                            @click="$dispatch('open-confirm', 'unlink-all')"
                            class="w-full px-4 py-2 bg-red-100 text-red-700 font-semibold rounded-lg hover:bg-red-200 transition text-sm"
                        >
                            Koppel Alles Los
                        </button>

                        <x-confirm-dialog 
                            trigger="unlink-all"
                            title="Alle Verkopers Ontkoppelen"
                            message="Weet je zeker dat je alle verkopers wilt ontkoppelen?"
                            confirmText="Ja, Ontkoppel Alles"
                            cancelText="Annuleren"
                            confirmColor="red"
                            icon="warning"
                        />

                        <form 
                            id="unlink-all-form" 
                            action="{{ route('contactpersonen.ontkoppel-alle-verkopers', $contactpersoon) }}" 
                            method="POST" 
                            style="display: none;"
                        >
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>

                    {{-- Verkoper Koppelen Form --}}
                    <div class="pt-4 border-t">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Verkoper Koppelen</h4>
                        <form action="{{ route('contactpersonen.koppel-verkoper', $contactpersoon) }}" method="POST" class="space-y-3">
                            @csrf
                            
                            <div>
                                <label for="verkoper_id" class="block text-xs font-medium text-gray-700 mb-1">Selecteer Verkoper</label>
                                <select id="verkoper_id" name="verkoper_id" required
                                    class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                                    <option value="">Kies een verkoper...</option>
                                    @foreach(\App\Models\Verkoper::where('is_actief', true)->get() as $verkoper)
                                        @if(!$gekoppeldeVerkopers->contains($verkoper->id))
                                        <option value="{{ $verkoper->id }}">{{ $verkoper->naam }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('verkoper_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="opmerking" class="block text-xs font-medium text-gray-700 mb-1">Opmerking (optioneel)</label>
                                <textarea id="opmerking" name="opmerking" rows="2"
                                    class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                                    placeholder="Bijv. Primair contactpersoon...">{{ old('opmerking') }}</textarea>
                                @error('opmerking')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="w-full px-4 py-2 bg-purple-600 text-white font-semibold rounded-lg hover:bg-purple-700 transition text-sm">
                                Koppel Verkoper
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
