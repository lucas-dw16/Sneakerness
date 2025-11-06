@extends('layouts.app')

@section('title', 'Contactpersonen Beheer')

@section('content')
<div class="space-y-6">
    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-gradient-to-br from-teal-500 to-cyan-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-teal-100 text-sm font-medium">Totaal Contacten</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-teal-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-3xl">👤</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Actieve Contacten</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['actief'] }}</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Met Email</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['met_email'] }}</p>
                </div>
                <div class="bg-purple-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Card --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-teal-500 to-cyan-600 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="text-white">
                    <h2 class="text-2xl font-bold">Contactpersonen Beheer</h2>
                    <p class="text-teal-100 mt-1">Beheer alle contactpersonen en hun gegevens</p>
                </div>
                @if(auth()->user()->isOrganisator())
                    <a
                        href="{{ route('contactpersonen.create') }}"
                        class="inline-flex items-center px-6 py-3 bg-white text-teal-600 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Nieuwe Contactpersoon
                    </a>
                @endif
            </div>
        </div>

        {{-- Search and Filters --}}
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <form method="GET" action="{{ route('contactpersonen.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Zoeken (Naam/Email)</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                        placeholder="Zoek naam of email..."
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="status" name="status" 
                        class="block w-full py-2.5 px-3 border border-gray-300 rounded-lg">
                        <option value="">Alle</option>
                        <option value="actief" {{ request('status') == 'actief' ? 'selected' : '' }}>Actief</option>
                        <option value="inactief" {{ request('status') == 'inactief' ? 'selected' : '' }}>Inactief</option>
                    </select>
                </div>

                <div class="flex items-end gap-3">
                    <button type="submit" class="flex-1 px-6 py-2.5 bg-teal-600 text-white font-medium rounded-lg hover:bg-teal-700">
                        Zoeken
                    </button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('contactpersonen.index') }}" class="px-6 py-2.5 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Contactpersonen Grid --}}
        <div class="p-6">
            @if($contactpersonen->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($contactpersonen as $contact)
                        <div class="bg-white border-2 border-teal-100 rounded-xl shadow-sm hover:shadow-lg hover:border-teal-300 transition overflow-hidden">
                            <div class="p-5">
                                <div class="flex items-center mb-4">
                                    <div class="flex-shrink-0 h-14 w-14 bg-gradient-to-br from-teal-400 to-cyan-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                        {{ strtoupper(substr($contact->naam ?? 'C', 0, 1)) }}
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-lg font-bold text-gray-900">{{ $contact->naam }}</p>
                                        @if($contact->status ?? true)
                                            <span class="inline-block px-2 py-0.5 text-xs font-medium bg-green-100 text-green-800 rounded-full">Actief</span>
                                        @else
                                            <span class="inline-block px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">Inactief</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="space-y-3 mb-4">
                                    @if($contact->email)
                                        <div class="flex items-start">
                                            <svg class="w-5 h-5 mr-3 mt-0.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            <a href="mailto:{{ $contact->email }}" class="text-sm text-teal-600 hover:text-teal-800 hover:underline break-all">
                                                {{ $contact->email }}
                                            </a>
                                        </div>
                                    @endif

                                    @if($contact->telefoonnummer)
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            <a href="tel:{{ $contact->telefoonnummer }}" class="text-sm text-gray-600 hover:text-gray-900">
                                                {{ $contact->telefoonnummer }}
                                            </a>
                                        </div>
                                    @endif

                                    @if($contact->functie)
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            <span class="text-sm text-gray-600">{{ $contact->functie }}</span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Gekoppelde Verkopers --}}
                                @php
                                    $gekoppeldeVerkopers = $contact->verkopers()->wherePivot('is_actief', true)->get();
                                @endphp
                                @if($gekoppeldeVerkopers->count() > 0)
                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <p class="text-xs font-medium text-gray-500 mb-2">Gekoppelde Verkopers:</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($gekoppeldeVerkopers as $verkoper)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                                    </svg>
                                                    {{ $verkoper->naam }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <div class="flex items-center gap-2 pt-4 border-t border-gray-200">
                                    <a href="{{ route('contactpersonen.show', $contact) }}" class="flex-1 text-center px-3 py-2 bg-indigo-100 text-indigo-700 font-medium rounded-lg hover:bg-indigo-200 transition text-sm">
                                        Details
                                    </a>
                                    
                                    @if(auth()->user()->isOrganisator())
                                        <a href="{{ route('contactpersonen.edit', $contact) }}" class="flex-1 text-center px-3 py-2 bg-teal-100 text-teal-700 font-medium rounded-lg hover:bg-teal-200 transition text-sm">
                                            Bewerk
                                        </a>
                                        
                                        <div x-data="{ 
                                            submitForm() {
                                                document.getElementById('delete-form-{{ $contact->id }}').submit();
                                            }
                                        }"
                                        @confirmed-delete-contact-{{ $contact->id }}.window="submitForm()">
                                            <button
                                                type="button"
                                                @click="$dispatch('open-confirm', 'delete-contact-{{ $contact->id }}')"
                                                class="flex-1 text-center px-3 py-2 bg-red-100 text-red-700 font-medium rounded-lg hover:bg-red-200 transition text-sm"
                                            >
                                                Verwijder
                                            </button>

                                            {{-- Confirm Dialog --}}
                                            <x-confirm-dialog 
                                                trigger="delete-contact-{{ $contact->id }}"
                                                title="Contactpersoon Verwijderen"
                                                message="Weet je zeker dat je '{{ $contact->naam }}' wilt verwijderen?"
                                                confirmText="Ja, Verwijder"
                                                cancelText="Annuleren"
                                                confirmColor="red"
                                                icon="danger"
                                            />

                                            {{-- Hidden Form --}}
                                            <form 
                                                id="delete-form-{{ $contact->id }}" 
                                                action="{{ route('contactpersonen.destroy', $contact) }}" 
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
                    <span class="text-6xl">👤</span>
                    <p class="mt-4 text-gray-500">Geen contactpersonen gevonden</p>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('contactpersonen.index') }}" class="mt-2 text-teal-600 hover:text-teal-800 font-medium">Reset filters</a>
                    @endif
                </div>
            @endif
        </div>

        @if($contactpersonen->hasPages())
        <div class="bg-gray-50 px-6 py-4 border-t">
            {{ $contactpersonen->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
