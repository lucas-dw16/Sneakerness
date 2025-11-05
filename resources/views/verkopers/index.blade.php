@extends('layouts.app')

@section('title', 'Verkopers Beheer')

@section('content')
<div class="space-y-6">
    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        {{-- Total Verkopers --}}
        <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-100 text-sm font-medium">Totaal Verkopers</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-indigo-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-3xl">🛍️</span>
                </div>
            </div>
        </div>

        {{-- Actief --}}
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Actieve Verkopers</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['actief'] }}</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Partners --}}
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Partner Status</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['speciale_status'] }}</p>
                </div>
                <div class="bg-purple-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-3xl">⭐</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Card --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="text-white">
                    <h2 class="text-2xl font-bold">Verkopers Beheer</h2>
                    <p class="text-indigo-100 mt-1">Beheer alle verkopers en hun stands</p>
                </div>
                <button
                    type="button"
                    @click="$dispatch('open-modal', 'create-verkoper')"
                    class="inline-flex items-center px-6 py-3 bg-white text-indigo-600 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Nieuwe Verkoper
                </button>
            </div>
        </div>

        {{-- Search and Filters --}}
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <form method="GET" action="{{ route('verkopers.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Search --}}
                <div>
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
                            placeholder="Zoek op naam..."
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        >
                    </div>
                </div>

                {{-- Status Filter --}}
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select 
                        id="status" 
                        name="status" 
                        class="block w-full py-2.5 px-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                        <option value="">Alle statussen</option>
                        <option value="actief" {{ request('status') == 'actief' ? 'selected' : '' }}>Actief</option>
                        <option value="inactief" {{ request('status') == 'inactief' ? 'selected' : '' }}>Inactief</option>
                    </select>
                </div>

                {{-- Search Button --}}
                <div class="flex items-end gap-3">
                    <button type="submit" class="flex-1 inline-flex justify-center items-center px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Zoeken
                    </button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('verkopers.index') }}" class="inline-flex items-center px-6 py-2.5 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Verkopers Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Verkoper</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Verkoopt</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dagen</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acties</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($verkopers as $verkoper)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-bold text-sm">
                                    {{ strtoupper(substr($verkoper->naam, 0, 2)) }}
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $verkoper->naam }}</div>
                                    @if($verkoper->speciale_status)
                                        <div class="text-xs text-purple-600 font-semibold">⭐ Partner</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $verkoper->stand_type === 'AA+' ? 'bg-purple-100 text-purple-800' : 
                                   ($verkoper->stand_type === 'AA' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ $verkoper->stand_type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $verkoper->verkoopt_soort }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded {{ $verkoper->dagen === 'Twee' ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $verkoper->dagen }} {{ $verkoper->dagen === 'Een' ? 'dag' : 'dagen' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($verkoper->is_actief)
                                <span class="flex items-center text-xs font-medium text-green-600">
                                    <span class="h-2 w-2 bg-green-600 rounded-full mr-2"></span>
                                    Actief
                                </span>
                            @else
                                <span class="flex items-center text-xs font-medium text-gray-400">
                                    <span class="h-2 w-2 bg-gray-400 rounded-full mr-2"></span>
                                    Inactief
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('verkopers.edit', $verkoper) }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-100 text-indigo-700 font-medium rounded-lg hover:bg-indigo-200 transition">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Bewerk
                                </a>
                                <button
                                    type="button"
                                    @click="$dispatch('open-modal', 'delete-verkoper-{{ $verkoper->id }}')"
                                    class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 font-medium rounded-lg hover:bg-red-200 transition"
                                >
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Deactiveer
                                </button>

                                {{-- Delete Confirmation Modal --}}
                                <x-confirm-modal 
                                    :name="'delete-verkoper-' . $verkoper->id"
                                    title="Verkoper Deactiveren"
                                    :message="'Weet je zeker dat je verkoper \'' . $verkoper->naam . '\' wilt deactiveren?'"
                                    type="warning"
                                    confirmText="Ja, Deactiveren"
                                    cancelText="Annuleren"
                                >
                                    <x-slot name="action">
                                        <form action="{{ route('verkopers.destroy', $verkoper) }}" method="POST" class="w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-3 bg-yellow-600 hover:bg-yellow-700 border border-transparent rounded-lg font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition shadow-lg">
                                                Ja, Deactiveren
                                            </button>
                                        </form>
                                    </x-slot>
                                </x-confirm-modal>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">Geen verkopers gevonden</p>
                            @if(request()->hasAny(['search', 'status']))
                                <a href="{{ route('verkopers.index') }}" class="mt-2 inline-flex items-center text-sm text-indigo-600 hover:text-indigo-700">
                                    Reset filters
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($verkopers->hasPages())
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            {{ $verkopers->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Create Verkoper Form Modal --}}
<x-form-modal 
    name="create-verkoper" 
    title="Nieuwe Verkoper Aanmaken"
    :action="route('verkopers.store')"
    method="POST"
    submitText="Verkoper Aanmaken"
    size="2xl"
>
    <div class="space-y-4">
        {{-- Basis Informatie --}}
        <div class="bg-indigo-50 rounded-lg p-3 border border-indigo-200">
            <div class="flex items-center text-indigo-900 font-semibold mb-3">
                <span class="bg-indigo-200 rounded-full p-2 mr-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </span>
                Verkoper Informatie
            </div>
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label for="naam" class="block text-sm font-medium text-gray-700 mb-1">Naam *</label>
                    <input type="text" id="naam" name="naam" value="{{ old('naam') }}" required 
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Bijv. Sneaker Store Amsterdam">
                    @error('naam')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="verkoopt_soort" class="block text-sm font-medium text-gray-700 mb-1">Verkoopt *</label>
                    <input type="text" id="verkoopt_soort" name="verkoopt_soort" value="{{ old('verkoopt_soort') }}" required 
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Bijv. Nike, Adidas, Jordan">
                    @error('verkoopt_soort')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Stand Details --}}
        <div class="bg-purple-50 rounded-lg p-3 border border-purple-200">
            <div class="flex items-center text-purple-900 font-semibold mb-3">
                <span class="bg-purple-200 rounded-full p-2 mr-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </span>
                Stand Details
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="stand_type" class="block text-sm font-medium text-gray-700 mb-1">Stand Type *</label>
                    <select id="stand_type" name="stand_type" required 
                        class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                        <option value="">Selecteer type...</option>
                        <option value="A" {{ old('stand_type') == 'A' ? 'selected' : '' }}>Type A - Standaard</option>
                        <option value="AA" {{ old('stand_type') == 'AA' ? 'selected' : '' }}>Type AA - Premium</option>
                        <option value="AA+" {{ old('stand_type') == 'AA+' ? 'selected' : '' }}>Type AA+ - Deluxe</option>
                    </select>
                    @error('stand_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="dagen" class="block text-sm font-medium text-gray-700 mb-1">Aantal Dagen *</label>
                    <select id="dagen" name="dagen" required 
                        class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                        <option value="">Selecteer...</option>
                        <option value="Een" {{ old('dagen') == 'Een' ? 'selected' : '' }}>Eén dag</option>
                        <option value="Twee" {{ old('dagen') == 'Twee' ? 'selected' : '' }}>Twee dagen</option>
                    </select>
                    @error('dagen')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Status --}}
        <div class="bg-yellow-50 rounded-lg p-3 border border-yellow-200">
            <div class="flex items-center text-yellow-900 font-semibold mb-3">
                <span class="bg-yellow-200 rounded-full p-2 mr-3">
                    <span class="text-lg">⭐</span>
                </span>
                Partner Status
            </div>
            <div>
                <label class="flex items-center">
                    <input type="checkbox" id="speciale_status" name="speciale_status" value="1" {{ old('speciale_status') ? 'checked' : '' }}
                        class="rounded border-gray-300 text-yellow-600 focus:ring-yellow-500">
                    <span class="ml-2 text-sm text-gray-700">Dit is een partner verkoper (speciale status)</span>
                </label>
            </div>
        </div>

        {{-- Logo & Notities --}}
        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
            <div class="flex items-center text-gray-900 font-semibold mb-3">
                <span class="bg-gray-200 rounded-full p-2 mr-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
                Logo & Notities (Optioneel)
            </div>
            <div class="space-y-4">
                <div>
                    <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">Logo URL</label>
                    <input type="text" id="logo" name="logo" value="{{ old('logo') }}" 
                        class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                        placeholder="https://example.com/logo.png">
                    @error('logo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="opmerking" class="block text-sm font-medium text-gray-700 mb-1">Opmerking</label>
                    <textarea id="opmerking" name="opmerking" rows="3" 
                        class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500" 
                        placeholder="Voeg eventuele notities toe...">{{ old('opmerking') }}</textarea>
                    @error('opmerking')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</x-form-modal>
@endsection
