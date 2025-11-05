@extends('layouts.app')

@section('title', 'Evenementen')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-purple-500 to-indigo-500 rounded-lg shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">🎪 Ontdek Evenementen</h1>
        <p class="text-purple-100">Browse door alle beschikbare evenementen en koop tickets</p>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="GET" action="{{ route('events.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            {{-- Zoeken --}}
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Zoek evenement</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                    placeholder="Naam...">
            </div>

            {{-- Filter Datum --}}
            <div>
                <label for="filter" class="block text-sm font-medium text-gray-700 mb-2">Datum filter</label>
                <select id="filter" name="filter"
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    <option value="">Alle evenementen</option>
                    <option value="aankomend" {{ request('filter') === 'aankomend' ? 'selected' : '' }}>Aankomend</option>
                    <option value="afgelopen" {{ request('filter') === 'afgelopen' ? 'selected' : '' }}>Afgelopen</option>
                </select>
            </div>

            {{-- Filter Locatie --}}
            <div>
                <label for="locatie" class="block text-sm font-medium text-gray-700 mb-2">Locatie</label>
                <input type="text" id="locatie" name="locatie" value="{{ request('locatie') }}"
                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                    placeholder="Stad/locatie...">
            </div>

            {{-- Knoppen --}}
            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-medium">
                    🔍 Zoeken
                </button>
                <a href="{{ route('events.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Evenementen Grid --}}
    @if($evenementen->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-12 text-center text-gray-500">
            <span class="text-6xl mb-4 block">🎪</span>
            <p class="text-lg font-medium">Geen evenementen gevonden</p>
            <p class="text-sm mt-2">Pas je filters aan of probeer later opnieuw</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($evenementen as $evenement)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    {{-- Event Header --}}
                    <div class="bg-gradient-to-r from-purple-500 to-indigo-500 p-6 text-white">
                        <div class="flex items-start justify-between mb-2">
                            <span class="text-4xl">🎪</span>
                            @if(\Carbon\Carbon::parse($evenement->datum)->isFuture())
                                <span class="px-3 py-1 bg-white/20 backdrop-blur-sm text-white text-xs rounded-full font-medium">
                                    Aankomend
                                </span>
                            @else
                                <span class="px-3 py-1 bg-gray-600/50 backdrop-blur-sm text-white text-xs rounded-full font-medium">
                                    Afgelopen
                                </span>
                            @endif
                        </div>
                        <h3 class="font-bold text-xl mb-1">{{ $evenement->naam }}</h3>
                        <p class="text-purple-100 text-sm">{{ $evenement->locatie ?? 'Locatie TBA' }}</p>
                    </div>

                    {{-- Event Details --}}
                    <div class="p-6 space-y-3">
                        <div class="flex items-center text-gray-700">
                            <span class="mr-2">📅</span>
                            <span class="text-sm font-medium">{{ \Carbon\Carbon::parse($evenement->datum)->format('d-m-Y') }}</span>
                        </div>

                        <div class="flex items-center text-gray-700">
                            <span class="mr-2">💰</span>
                            <span class="text-sm font-bold text-green-600">€{{ number_format($evenement->ticket_prijs, 2, ',', '.') }} per ticket</span>
                        </div>

                        @if($evenement->aantal_tickets_per_tijdslot)
                            <div class="flex items-center text-gray-700">
                                <span class="mr-2">🎟️</span>
                                <span class="text-sm">Max. {{ $evenement->aantal_tickets_per_tijdslot }} tickets per tijdslot</span>
                            </div>
                        @endif

                        @if($evenement->beschikbare_stands)
                            <div class="flex items-center text-gray-700">
                                <span class="mr-2">🏬</span>
                                <span class="text-sm">{{ $evenement->beschikbare_stands }} stands beschikbaar</span>
                            </div>
                        @endif

                        @if($evenement->opmerking)
                            <div class="mt-3 pt-3 border-t border-gray-200">
                                <p class="text-xs text-gray-600 italic">{{ Str::limit($evenement->opmerking, 100) }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="p-6 pt-0">
                        <a href="{{ route('events.show', $evenement) }}" 
                           class="block w-full text-center px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-medium">
                            Bekijk Details & Koop Tickets →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $evenementen->links() }}
        </div>
    @endif
</div>
@endsection
