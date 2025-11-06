@extends('layouts.app')

@section('title', 'Evenementen Beheer')

@section('content')
{{-- 
    Evenementen Index View - Premium Design met Modal System
    
    Features:
    - Statistics cards met icons (totaal, actief, upcoming, stands)
    - Search op naam en locatie
    - Filters op status en datum
    - Modal voor create en delete
    - Responsive card layout
    - Date badges
--}}

<div class="space-y-6">
    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Evenementen --}}
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Totaal Evenementen</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Actief --}}
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Actieve Evenementen</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['actief'] }}</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Upcoming --}}
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Aankomende Events</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['upcoming'] }}</p>
                </div>
                <div class="bg-purple-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-3xl">📅</span>
                </div>
            </div>
        </div>

        {{-- Beschikbare Stands --}}
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Beschikbare Stands</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['beschikbare_stands'] }}</p>
                </div>
                <div class="bg-orange-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-3xl">🏪</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Card --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        {{-- Header with Search and Actions --}}
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="text-white">
                    <h2 class="text-2xl font-bold">Evenementen Beheer</h2>
                    <p class="text-blue-100 mt-1">Beheer alle evenementen en sneaker beurzen</p>
                </div>
                @if(auth()->user()->isOrganisator())
                    <button
                        type="button"
                        @click="$dispatch('open-modal', 'create-evenement')"
                        class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Nieuw Evenement
                    </button>
                @endif
            </div>
        </div>

        {{-- Search and Filters --}}
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <form method="GET" action="{{ route('evenementen.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                {{-- Search --}}
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Zoeken</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="search" 
                            name="search" 
                            value="{{ request('search') }}"
                            placeholder="Zoek op naam of locatie..."
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>
                </div>

                {{-- Status Filter --}}
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select 
                        id="status" 
                        name="status" 
                        class="block w-full py-2.5 px-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                        <option value="">Alle statussen</option>
                        <option value="actief" {{ request('status') == 'actief' ? 'selected' : '' }}>Actief</option>
                        <option value="inactief" {{ request('status') == 'inactief' ? 'selected' : '' }}>Inactief</option>
                    </select>
                </div>

                {{-- Datum Filter --}}
                <div>
                    <label for="datum_filter" class="block text-sm font-medium text-gray-700 mb-2">Datum</label>
                    <select 
                        id="datum_filter" 
                        name="datum_filter" 
                        class="block w-full py-2.5 px-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                        <option value="">Alle datums</option>
                        <option value="upcoming" {{ request('datum_filter') == 'upcoming' ? 'selected' : '' }}>Aankomende</option>
                        <option value="past" {{ request('datum_filter') == 'past' ? 'selected' : '' }}>Afgelopen</option>
                    </select>
                </div>

                {{-- Search Button --}}
                <div class="md:col-span-4 flex gap-3">
                    <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Zoeken
                    </button>
                    @if(request()->hasAny(['search', 'status', 'datum_filter']))
                        <a href="{{ route('evenementen.index') }}" class="inline-flex items-center px-6 py-2.5 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition">
                            Reset filters
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Evenementen Grid --}}
        <div class="p-6">
            @if($evenementen->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($evenementen as $evenement)
                        <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition overflow-hidden group">
                            {{-- Date Badge --}}
                            <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-4 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-3xl font-bold">{{ \Carbon\Carbon::parse($evenement->datum)->format('d') }}</p>
                                        <p class="text-sm opacity-90">{{ \Carbon\Carbon::parse($evenement->datum)->format('M Y') }}</p>
                                    </div>
                                    <div class="text-right">
                                        @if($evenement->is_actief)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Actief
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                Inactief
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Content --}}
                            <div class="p-5">
                                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition">
                                    {{ $evenement->naam }}
                                </h3>
                                
                                <div class="space-y-2 mb-4">
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        {{ $evenement->locatie }}
                                    </div>
                                    
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $evenement->aantal_tickets_per_tijdslot }} tickets/tijdslot
                                    </div>

                                    <div class="flex items-center text-sm text-gray-600">
                                        <span class="mr-2">🏪</span>
                                        {{ $evenement->beschikbare_stands }} beschikbare stands
                                    </div>
                                </div>

                                {{-- Stats --}}
                                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                                    <div class="text-xs text-gray-500">
                                        <span class="font-medium">{{ $evenement->stands_count ?? 0 }}</span> stands
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <span class="font-medium">{{ $evenement->tickets_count ?? 0 }}</span> tickets
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <span class="font-medium">{{ $evenement->prijzen_count ?? 0 }}</span> prijzen
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="flex items-center gap-2 mt-4">
                                    @if(auth()->user()->isOrganisator())
                                        <a href="{{ route('evenementen.edit', $evenement) }}" class="flex-1 inline-flex justify-center items-center px-3 py-2 bg-indigo-100 text-indigo-700 font-medium rounded-lg hover:bg-indigo-200 transition text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Bewerk
                                        </a>
                                        
                                        {{-- Deactiveer button met inline confirm --}}
                                        <div x-data="{ 
                                            submitDelete() {
                                                document.getElementById('delete-form-{{ $evenement->id }}').submit();
                                            }
                                        }"
                                        @confirmed-delete-evenement-{{ $evenement->id }}.window="submitDelete()"
                                        class="flex-1">
                                            <button
                                                type="button"
                                                @click="$dispatch('open-confirm', 'delete-evenement-{{ $evenement->id }}')"
                                                class="w-full inline-flex justify-center items-center px-3 py-2 bg-red-100 text-red-700 font-medium rounded-lg hover:bg-red-200 transition text-sm"
                                            >
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Deactiveer
                                            </button>

                                            {{-- Confirm Dialog --}}
                                            <x-confirm-dialog 
                                                :trigger="'delete-evenement-' . $evenement->id"
                                                title="Evenement Deactiveren"
                                                :message="'Weet je zeker dat je evenement \'' . $evenement->naam . '\' wilt deactiveren? Evenementen met actieve stands of tickets kunnen niet worden gedeactiveerd.'"
                                                confirmText="Ja, Deactiveren"
                                                cancelText="Annuleren"
                                                confirmColor="red"
                                                icon="warning"
                                            />

                                            {{-- Hidden Form --}}
                                            <form 
                                                id="delete-form-{{ $evenement->id }}" 
                                                action="{{ route('evenementen.destroy', $evenement) }}" 
                                                method="POST" 
                                                style="display: none;"
                                            >
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500">Geen evenementen gevonden</p>
                    @if(request()->hasAny(['search', 'status', 'datum_filter']))
                        <a href="{{ route('evenementen.index') }}" class="mt-2 inline-flex items-center text-sm text-blue-600 hover:text-blue-700">
                            Reset filters
                        </a>
                    @endif
                </div>
            @endif
        </div>

        {{-- Pagination --}}
        @if($evenementen->hasPages())
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            {{ $evenementen->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Create Evenement Form Modal --}}
<x-form-modal 
    name="create-evenement" 
    title="Nieuw Evenement Aanmaken"
    :action="route('evenementen.store')"
    method="POST"
    submitText="Evenement Aanmaken"
    size="2xl"
>
    <div class="space-y-4">
        {{-- Basis Informatie --}}
        <div class="bg-blue-50 rounded-lg p-3 border border-blue-200">
            <div class="flex items-center text-blue-900 font-semibold mb-3">
                <span class="bg-blue-200 rounded-full p-2 mr-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
                Evenement Informatie
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="naam" class="block text-sm font-medium text-gray-700 mb-1">Evenement Naam *</label>
                    <input type="text" id="naam" name="naam" value="{{ old('naam') }}" required 
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Bijv. Sneakerness Amsterdam 2025">
                    @error('naam')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="datum" class="block text-sm font-medium text-gray-700 mb-1">Datum *</label>
                    <input type="date" id="datum" name="datum" value="{{ old('datum') }}" required 
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    @error('datum')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="locatie" class="block text-sm font-medium text-gray-700 mb-1">Locatie *</label>
                    <input type="text" id="locatie" name="locatie" value="{{ old('locatie') }}" required 
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Bijv. RAI Amsterdam">
                    @error('locatie')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Capaciteit --}}
        <div class="bg-purple-50 rounded-lg p-3 border border-purple-200">
            <div class="flex items-center text-purple-900 font-semibold mb-3">
                <span class="bg-purple-200 rounded-full p-2 mr-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </span>
                Capaciteit & Beschikbaarheid
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="aantal_tickets_per_tijdslot" class="block text-sm font-medium text-gray-700 mb-1">Tickets per Tijdslot *</label>
                    <input type="number" id="aantal_tickets_per_tijdslot" name="aantal_tickets_per_tijdslot" value="{{ old('aantal_tickets_per_tijdslot', 100) }}" required min="1"
                        class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                    @error('aantal_tickets_per_tijdslot')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="beschikbare_stands" class="block text-sm font-medium text-gray-700 mb-1">Beschikbare Stands *</label>
                    <input type="number" id="beschikbare_stands" name="beschikbare_stands" value="{{ old('beschikbare_stands', 50) }}" required min="0"
                        class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                    @error('beschikbare_stands')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Notities --}}
        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
            <div class="flex items-center text-gray-900 font-semibold mb-3">
                <span class="bg-gray-200 rounded-full p-2 mr-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                </span>
                Notities (Optioneel)
            </div>
            <div>
                <label for="opmerking" class="block text-sm font-medium text-gray-700 mb-1">Opmerking</label>
                <textarea id="opmerking" name="opmerking" rows="3" 
                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500" 
                    placeholder="Voeg eventuele notities of bijzonderheden toe...">{{ old('opmerking') }}</textarea>
                @error('opmerking')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</x-form-modal>
@endsection
