@extends('layouts.app')

@section('title', '🏬 Beschikbare Stands')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-green-500 via-emerald-500 to-teal-500 rounded-xl shadow-2xl p-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold mb-2">🏬 Beschikbare Stands</h1>
                <p class="text-green-100 text-lg">Reserveer jouw standplaats voor aankomende evenementen</p>
            </div>
            <div class="bg-white/20 px-6 py-4 rounded-xl">
                <p class="text-sm text-green-100">Beschikbaar</p>
                <p class="text-4xl font-bold">{{ $beschikbare_stands->count() }}</p>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-lg p-6">
        <form method="GET" action="{{ route('stands.beschikbaar') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            {{-- Event Filter --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">🎪 Evenement</label>
                <select name="evenement_id" class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                    <option value="">Alle evenementen</option>
                    @foreach($evenementen as $event)
                        <option value="{{ $event->id }}" {{ request('evenement_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->naam }} ({{ \Carbon\Carbon::parse($event->datum)->format('d M Y') }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Type Filter --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">📦 Stand Type</label>
                <select name="stand_type" class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                    <option value="">Alle types</option>
                    <option value="A" {{ request('stand_type') == 'A' ? 'selected' : '' }}>Type A</option>
                    <option value="AA" {{ request('stand_type') == 'AA' ? 'selected' : '' }}>Type AA</option>
                    <option value="AA+" {{ request('stand_type') == 'AA+' ? 'selected' : '' }}>Type AA+</option>
                </select>
            </div>

            {{-- Price Range --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">💰 Max Prijs</label>
                <select name="max_prijs" class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                    <option value="">Geen limiet</option>
                    <option value="500" {{ request('max_prijs') == '500' ? 'selected' : '' }}>€500</option>
                    <option value="1000" {{ request('max_prijs') == '1000' ? 'selected' : '' }}>€1.000</option>
                    <option value="2000" {{ request('max_prijs') == '2000' ? 'selected' : '' }}>€2.000</option>
                    <option value="5000" {{ request('max_prijs') == '5000' ? 'selected' : '' }}>€5.000</option>
                </select>
            </div>

            {{-- Submit Button --}}
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-3 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition">
                    🔍 Filter
                </button>
            </div>
        </form>

        {{-- Clear Filters --}}
        @if(request()->hasAny(['evenement_id', 'stand_type', 'max_prijs']))
            <div class="mt-4 text-center">
                <a href="{{ route('stands.beschikbaar') }}" class="text-gray-600 hover:text-gray-800 text-sm font-medium">
                    ✕ Wis filters
                </a>
            </div>
        @endif
    </div>

    {{-- Available Stands Grid --}}
    @if($beschikbare_stands->isEmpty())
        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
            <div class="bg-gray-100 w-32 h-32 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="text-7xl">🏬</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">Geen beschikbare stands</h3>
            <p class="text-gray-600 mb-6">
                @if(request()->hasAny(['evenement_id', 'stand_type', 'max_prijs']))
                    Geen stands gevonden met deze filters. Probeer andere criteria.
                @else
                    Op dit moment zijn er geen stands beschikbaar voor reservering.
                @endif
            </p>
            @if(request()->hasAny(['evenement_id', 'stand_type', 'max_prijs']))
                <a href="{{ route('stands.beschikbaar') }}" class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition">
                    Bekijk alle stands
                </a>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($beschikbare_stands as $stand)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all hover:-translate-y-1 border-2 border-gray-200 hover:border-green-400">
                    {{-- Stand Header --}}
                    <div class="bg-gradient-to-r from-green-500 to-emerald-500 p-4 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <div class="bg-white/20 px-3 py-1 rounded-lg">
                                <p class="text-2xl font-bold">{{ $stand->nummer ?? 'Stand #' . $stand->id }}</p>
                            </div>
                            <span class="px-3 py-1 bg-white text-green-600 text-xs rounded-full font-bold">
                                ✓ Beschikbaar
                            </span>
                        </div>
                        <h3 class="font-bold text-xl">{{ $stand->evenement->naam ?? 'Evenement' }}</h3>
                        @if($stand->evenement)
                            <p class="text-sm text-green-100 mt-1">
                                📅 {{ \Carbon\Carbon::parse($stand->evenement->datum)->format('d F Y') }}
                            </p>
                        @endif
                    </div>

                    {{-- Stand Details --}}
                    <div class="p-6">
                        <div class="space-y-3 mb-6">
                            <div class="flex items-center justify-between py-2 border-b border-gray-200">
                                <span class="text-gray-600 flex items-center">
                                    <span class="mr-2">📦</span> Type
                                </span>
                                <span class="font-bold text-green-600 text-lg">{{ $stand->stand_type }}</span>
                            </div>
                            
                            @if($stand->locatie)
                                <div class="flex items-center justify-between py-2 border-b border-gray-200">
                                    <span class="text-gray-600 flex items-center">
                                        <span class="mr-2">📍</span> Locatie
                                    </span>
                                    <span class="font-medium text-gray-800">{{ $stand->locatie }}</span>
                                </div>
                            @endif

                            @if($stand->grootte)
                                <div class="flex items-center justify-between py-2 border-b border-gray-200">
                                    <span class="text-gray-600 flex items-center">
                                        <span class="mr-2">📏</span> Grootte
                                    </span>
                                    <span class="font-medium text-gray-800">{{ $stand->grootte }}</span>
                                </div>
                            @endif

                            <div class="flex items-center justify-between py-2">
                                <span class="text-gray-600 flex items-center">
                                    <span class="mr-2">💰</span> Prijs
                                </span>
                                <span class="font-bold text-2xl text-green-600">€{{ number_format($stand->prijs, 2) }}</span>
                            </div>
                        </div>

                        @if($stand->opmerking)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                                <p class="text-xs text-blue-700">
                                    <span class="font-bold">ℹ️ Info:</span> {{ Str::limit($stand->opmerking, 120) }}
                                </p>
                            </div>
                        @endif

                        {{-- Action Buttons --}}
                        <div class="space-y-3">
                            <a href="{{ route('stands.show', $stand) }}" 
                               class="block w-full px-4 py-3 bg-gray-100 text-gray-700 text-center font-bold rounded-lg hover:bg-gray-200 transition">
                                👁️ Bekijk Details
                            </a>
                            
                            <form method="POST" action="{{ route('stands.reserveer', $stand) }}" class="w-full">
                                @csrf
                                <button type="submit" 
                                        class="w-full px-4 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-bold rounded-lg hover:from-green-700 hover:to-emerald-700 transition shadow-lg hover:shadow-xl">
                                    🎯 Reserveer Nu
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($beschikbare_stands->hasPages())
            <div class="mt-8">
                {{ $beschikbare_stands->links() }}
            </div>
        @endif
    @endif

    {{-- Info Section --}}
    <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6">
        <div class="flex items-start">
            <span class="text-3xl mr-4">ℹ️</span>
            <div>
                <h4 class="font-bold text-blue-900 text-lg mb-2">Reserveringsproces</h4>
                <ul class="space-y-2 text-blue-800 text-sm">
                    <li class="flex items-start">
                        <span class="mr-2">1️⃣</span>
                        <span>Selecteer een beschikbare stand die bij jou past</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">2️⃣</span>
                        <span>Klik op "Reserveer Nu" en voltooi de betaling via iDEAL</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">3️⃣</span>
                        <span>Na succesvolle betaling is de stand officieel van jou!</span>
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">4️⃣</span>
                        <span>Je ontvangt een bevestigingsmail met alle details</span>
                    </li>
                </ul>
                <div class="mt-4 pt-4 border-t border-blue-200">
                    <p class="text-sm text-blue-700">
                        <span class="font-bold">💡 Tip:</span> Reserveer vroeg! Populaire locaties zijn snel uitverkocht.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
