@extends('layouts.app')

@section('title', 'Stands Beheer')

@section('content')
<div class="space-y-6">
    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Totaal Stands</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-3xl">🏪</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Verhuurd</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['verhuurd'] }}</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Beschikbaar</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['beschikbaar'] }}</p>
                </div>
                <div class="bg-orange-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-3xl">📦</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Type A</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['type_a'] }}</p>
                </div>
                <div class="bg-purple-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-2xl font-bold">A</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-pink-100 text-sm font-medium">Type AA+</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['type_aa_plus'] }}</p>
                </div>
                <div class="bg-pink-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-2xl font-bold">AA+</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Card --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="text-white">
                    <h2 class="text-2xl font-bold">Stands Beheer</h2>
                    <p class="text-blue-100 mt-1">Beheer alle stands en verhuurstatus</p>
                </div>
                @if(auth()->user()->isOrganisator())
                    <a
                        href="{{ route('stands.create') }}"
                        class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Nieuwe Stand
                    </a>
                @endif
            </div>
        </div>

        {{-- Search and Filters --}}
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <form method="GET" action="{{ route('stands.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Zoeken (Verkoper)</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                        placeholder="Zoek verkoper..."
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="stand_type" class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                    <select id="stand_type" name="stand_type" 
                        class="block w-full py-2.5 px-3 border border-gray-300 rounded-lg">
                        <option value="">Alle types</option>
                        <option value="A" {{ request('stand_type') == 'A' ? 'selected' : '' }}>Type A</option>
                        <option value="AA" {{ request('stand_type') == 'AA' ? 'selected' : '' }}>Type AA</option>
                        <option value="AA+" {{ request('stand_type') == 'AA+' ? 'selected' : '' }}>Type AA+</option>
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Verhuur Status</label>
                    <select id="status" name="status" 
                        class="block w-full py-2.5 px-3 border border-gray-300 rounded-lg">
                        <option value="">Alle</option>
                        <option value="verhuurd" {{ request('status') == 'verhuurd' ? 'selected' : '' }}>Verhuurd</option>
                        <option value="beschikbaar" {{ request('status') == 'beschikbaar' ? 'selected' : '' }}>Beschikbaar</option>
                    </select>
                </div>

                <div class="flex items-end gap-3">
                    <button type="submit" class="flex-1 px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700">
                        Zoeken
                    </button>
                    @if(request()->hasAny(['search', 'stand_type', 'status']))
                        <a href="{{ route('stands.index') }}" class="px-6 py-2.5 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Stands Grid --}}
        <div class="p-6">
            @if($stands->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($stands as $stand)
                        <div class="bg-white border-2 {{ $stand->verhuurd_status ? 'border-green-200' : 'border-gray-200' }} rounded-xl shadow-sm hover:shadow-md transition overflow-hidden">
                            <div class="p-5">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="px-3 py-1 text-sm font-bold rounded-lg 
                                        {{ $stand->stand_type === 'AA+' ? 'bg-pink-100 text-pink-800' : 
                                           ($stand->stand_type === 'AA' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800') }}">
                                        {{ $stand->stand_type }}
                                    </span>
                                    @if($stand->verhuurd_status)
                                        <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Verhuurd</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-medium bg-orange-100 text-orange-800 rounded-full">Beschikbaar</span>
                                    @endif
                                </div>

                                <div class="space-y-2 mb-4">
                                    <div class="flex items-center text-sm">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                        <span class="text-gray-600">{{ $stand->verkoper ? $stand->verkoper->naam : 'Geen verkoper' }}</span>
                                    </div>
                                    <div class="flex items-center text-sm">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-gray-600">{{ $stand->evenement ? $stand->evenement->naam : 'Geen evenement' }}</span>
                                    </div>
                                    <div class="flex items-center text-sm font-semibold text-indigo-600">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        €{{ number_format($stand->prijs, 2, ',', '.') }}
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 pt-4 border-t border-gray-200">
                                    @if(auth()->user()->isOrganisator())
                                        <a href="{{ route('stands.edit', $stand) }}" class="flex-1 text-center px-3 py-2 bg-indigo-100 text-indigo-700 font-medium rounded-lg hover:bg-indigo-200 transition text-sm">
                                            Bewerk
                                        </a>
                                        <button
                                            type="button"
                                            @click="$dispatch('open-modal', 'delete-stand-{{ $stand->id }}')"
                                            class="flex-1 text-center px-3 py-2 bg-red-100 text-red-700 font-medium rounded-lg hover:bg-red-200 transition text-sm"
                                        >
                                            Deactiveer
                                        </button>

                                        <x-confirm-modal 
                                            :name="'delete-stand-' . $stand->id"
                                            title="Stand Deactiveren"
                                            message="Weet je zeker dat je deze stand wilt deactiveren?"
                                            type="warning"
                                            confirmText="Ja, Deactiveren"
                                        >
                                            <x-slot name="action">
                                                <form action="{{ route('stands.destroy', $stand) }}" method="POST" class="w-full">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="w-full px-4 py-3 bg-yellow-600 hover:bg-yellow-700 text-white font-medium rounded-lg">
                                                        Ja, Deactiveren
                                                    </button>
                                                </form>
                                            </x-slot>
                                        </x-confirm-modal>
                                    @elseif(auth()->user()->isVerkoper())
                                        <div x-data="{ 
                                            submitForm() {
                                                document.getElementById('cancel-form-{{ $stand->id }}').submit();
                                            }
                                        }"
                                        @confirmed-cancel-stand-{{ $stand->id }}.window="submitForm()"
                                        class="flex gap-2">
                                            <a href="{{ route('stands.show', $stand) }}" class="flex-1 text-center px-3 py-2 bg-blue-100 text-blue-700 font-medium rounded-lg hover:bg-blue-200 transition text-sm">
                                                Details
                                            </a>
                                            
                                            {{-- Wijzigen button - ALTIJD ZICHTBAAR --}}
                                            <a href="{{ route('stands.edit', $stand) }}" class="flex-1 text-center px-3 py-2 bg-indigo-100 text-indigo-700 font-medium rounded-lg hover:bg-indigo-200 transition text-sm">
                                                Wijzigen
                                            </a>
                                            
                                            {{-- Annuleren button - ALTIJD ZICHTBAAR --}}
                                            <button
                                                type="button"
                                                @click="$dispatch('open-confirm', 'cancel-stand-{{ $stand->id }}')"
                                                class="flex-1 px-3 py-2 bg-orange-100 text-orange-700 font-medium rounded-lg hover:bg-orange-200 transition text-sm"
                                            >
                                                Annuleren
                                            </button>

                                            <!-- Confirm Dialog -->
                                            <x-confirm-dialog 
                                                :trigger="'cancel-stand-' . $stand->id"
                                                title="Reservering Annuleren"
                                                message="Weet je zeker dat je deze reservering wilt annuleren? De stand wordt weer beschikbaar voor andere verkopers en je kunt deze actie niet ongedaan maken."
                                                confirmText="Ja, Annuleer Reservering"
                                                cancelText="Nee, Behouden"
                                                confirmColor="orange"
                                                icon="warning"
                                            />

                                            <!-- Hidden Form -->
                                            <form 
                                                id="cancel-form-{{ $stand->id }}" 
                                                action="{{ route('stands.destroy', $stand) }}" 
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
                    <span class="text-6xl">🏪</span>
                    <p class="mt-4 text-gray-500">Geen stands gevonden</p>
                    @if(request()->hasAny(['search', 'stand_type', 'status']))
                        <a href="{{ route('stands.index') }}" class="mt-2 text-indigo-600 hover:text-indigo-800 font-medium">Reset filters</a>
                    @endif
                </div>
            @endif
        </div>

        @if($stands->hasPages())
        <div class="bg-gray-50 px-6 py-4 border-t">
            {{ $stands->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
