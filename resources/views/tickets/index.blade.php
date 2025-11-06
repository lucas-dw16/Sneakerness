@extends('layouts.app')

@section('title', 'Tickets Beheer')

@section('content')
<div class="space-y-6">
    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm font-medium">Totaal Tickets</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-emerald-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-3xl">🎫</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Wacht op Betaling</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['wacht_op_betaling'] }}</p>
                </div>
                <div class="bg-yellow-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-2xl">⏳</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Betaald</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['betaald'] }}</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-2xl">💰</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Actief</p>
                    <p class="text-3xl font-bold mt-1">{{ $stats['actief'] }}</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-2xl">✓</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Totale Opbrengst</p>
                    <p class="text-2xl font-bold mt-1">€{{ number_format($stats['totale_opbrengst'] ?? 0, 2, ',', '.') }}</p>
                </div>
                <div class="bg-purple-400 bg-opacity-30 rounded-full p-3">
                    <span class="text-2xl">💶</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Card --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-emerald-500 to-green-600 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="text-white">
                    <h2 class="text-2xl font-bold">
                        @if(auth()->user()->isOrganisator())
                            🎟️ Tickets Beheer
                        @elseif(auth()->user()->isVerkoper())
                            🎟️ Mijn Verkochte Tickets
                        @else
                            🎟️ Mijn Tickets
                        @endif
                    </h2>
                    <p class="text-emerald-100 mt-1">
                        @if(auth()->user()->isOrganisator())
                            Beheer alle tickets in het systeem
                        @elseif(auth()->user()->isVerkoper())
                            Tickets voor jouw stands en evenementen
                        @else
                            Al je gekochte tickets op één plek
                        @endif
                    </p>
                </div>
                @if(auth()->user()->isOrganisator())
                <a
                    href="{{ route('tickets.create') }}"
                    class="inline-flex items-center px-6 py-3 bg-white text-emerald-600 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Handmatig Ticket Uitgeven
                </a>
                @endif
            </div>
        </div>

        {{-- Search and Filters --}}
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <form method="GET" action="{{ route('tickets.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Zoeken</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                        placeholder="Zoek evenement of bezoeker..."
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="evenement_id" class="block text-sm font-medium text-gray-700 mb-2">Evenement</label>
                    <select id="evenement_id" name="evenement_id" 
                        class="block w-full py-2.5 px-3 border border-gray-300 rounded-lg">
                        <option value="">Alle evenementen</option>
                        @foreach($evenementen ?? [] as $evenement)
                            <option value="{{ $evenement->id }}" {{ request('evenement_id') == $evenement->id ? 'selected' : '' }}>
                                {{ $evenement->naam }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="status" name="status" 
                        class="block w-full py-2.5 px-3 border border-gray-300 rounded-lg">
                        <option value="">Alle statussen</option>
                        @foreach(\App\Models\Ticket::getStatuses() as $value => $label)
                            <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="datum_van" class="block text-sm font-medium text-gray-700 mb-2">Datum Van</label>
                    <input type="date" id="datum_van" name="datum_van" value="{{ request('datum_van') }}"
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>

                <div class="flex items-end gap-3">
                    <button type="submit" class="flex-1 px-6 py-2.5 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700">
                        Filteren
                    </button>
                    @if(request()->hasAny(['search', 'evenement_id', 'status', 'datum_van']))
                        <a href="{{ route('tickets.index') }}" class="px-6 py-2.5 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tickets Table --}}
        <div class="p-6">
            @if($tickets->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                @if(!auth()->user()->isBezoeker())
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                @endif
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bezoeker</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Evenement</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tijdslot</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aantal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prijs</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Totaal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Datum</th>
                                @if(auth()->user()->isOrganisator())
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acties</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($tickets as $ticket)
                            <tr class="hover:bg-gray-50 transition">
                                @if(!auth()->user()->isBezoeker())
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="text-sm font-mono text-gray-600">#{{ $ticket->id }}</span>
                                </td>
                                @endif
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="shrink-0 h-10 w-10 bg-gradient-to-br from-emerald-400 to-green-500 rounded-full flex items-center justify-center text-white font-bold">
                                            {{ strtoupper(substr($ticket->bezoeker->naam ?? 'B', 0, 1)) }}
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">{{ $ticket->bezoeker->naam ?? 'Onbekend' }}</p>
                                            <p class="text-xs text-gray-500">{{ $ticket->bezoeker->email ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $ticket->evenement->naam ?? 'Onbekend' }}</p>
                                        @if($ticket->evenement && $ticket->evenement->datum)
                                            <p class="text-xs text-gray-500">📅 {{ \Carbon\Carbon::parse($ticket->evenement->datum)->format('d-m-Y') }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($ticket->tijdslot)
                                        <span class="px-2 py-1 text-xs font-medium bg-indigo-100 text-indigo-800 rounded">
                                            {{ $ticket->tijdslot }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-center">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-sm font-bold rounded">
                                        {{ $ticket->aantal }}x
                                    </span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700">
                                    @if($ticket->prijs)
                                        €{{ number_format($ticket->prijs, 2, ',', '.') }}
                                    @else
                                        <span class="text-gray-400">Gratis</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-semibold text-green-600">
                                    €{{ number_format($ticket->totaal_prijs, 2, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        {{ $ticket->status_badge_color === 'yellow' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $ticket->status_badge_color === 'green' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $ticket->status_badge_color === 'blue' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $ticket->status_badge_color === 'red' ? 'bg-red-100 text-red-800' : '' }}">
                                        {{ $ticket->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $ticket->datum_aangemaakt ? $ticket->datum_aangemaakt->format('d-m-Y H:i') : '-' }}
                                </td>
                                @if(auth()->user()->isOrganisator())
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('tickets.edit', $ticket) }}" 
                                           class="text-indigo-600 hover:text-indigo-900 font-medium"
                                           title="Bewerken">
                                            ✏️
                                        </a>
                                        
                                        @if($ticket->status !== \App\Models\Ticket::STATUS_GEANNULEERD)
                                        <button
                                            type="button"
                                            @click="$dispatch('open-modal', 'cancel-ticket-{{ $ticket->id }}')"
                                            class="text-orange-600 hover:text-orange-900 font-medium"
                                            title="Annuleren">
                                            ❌
                                        </button>
                                        @endif

                                        <button
                                            type="button"
                                            @click="$dispatch('open-modal', 'delete-ticket-{{ $ticket->id }}')"
                                            class="text-red-600 hover:text-red-900 font-medium"
                                            title="Verwijderen">
                                            🗑️
                                        </button>

                                        {{-- Cancel Modal --}}
                                        <x-form-modal 
                                            :name="'cancel-ticket-' . $ticket->id"
                                            title="Ticket Annuleren"
                                            maxWidth="lg"
                                        >
                                            <form action="{{ route('tickets.cancel', $ticket) }}" method="POST" class="space-y-4">
                                                @csrf
                                                <div>
                                                    <label for="annulering_reden_{{ $ticket->id }}" class="block text-sm font-medium text-gray-700 mb-2">
                                                        Reden voor annulering *
                                                    </label>
                                                    <textarea 
                                                        id="annulering_reden_{{ $ticket->id }}" 
                                                        name="annulering_reden" 
                                                        rows="4" 
                                                        required
                                                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500"
                                                        placeholder="Bijv: Dubbele boeking, bezoeker heeft geannuleerd, etc..."></textarea>
                                                </div>

                                                <div class="flex items-center">
                                                    <input 
                                                        type="checkbox" 
                                                        id="verstuur_refund_mail_{{ $ticket->id }}" 
                                                        name="verstuur_refund_mail" 
                                                        value="1"
                                                        class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500">
                                                    <label for="verstuur_refund_mail_{{ $ticket->id }}" class="ml-2 text-sm text-gray-700">
                                                        Verstuur refund/annulerings email naar bezoeker
                                                    </label>
                                                </div>

                                                <div class="flex items-center gap-3 pt-4 border-t">
                                                    <button type="submit" class="flex-1 px-4 py-3 bg-orange-600 hover:bg-orange-700 text-white font-medium rounded-lg">
                                                        Ticket Annuleren
                                                    </button>
                                                    <button 
                                                        type="button" 
                                                        @click="$dispatch('close-modal', 'cancel-ticket-{{ $ticket->id }}')"
                                                        class="px-4 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg">
                                                        Sluiten
                                                    </button>
                                                </div>
                                            </form>
                                        </x-form-modal>

                                        {{-- Delete Modal --}}
                                        <x-confirm-modal 
                                            :name="'delete-ticket-' . $ticket->id"
                                            title="Ticket Verwijderen"
                                            message="Weet je zeker dat je dit ticket definitief wilt verwijderen? Deze actie kan niet ongedaan worden gemaakt."
                                            type="danger"
                                            confirmText="Ja, Verwijderen"
                                        >
                                            <x-slot name="action">
                                                <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" class="w-full">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="w-full px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg">
                                                        Ja, Definitief Verwijderen
                                                    </button>
                                                </form>
                                            </x-slot>
                                        </x-confirm-modal>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <span class="text-6xl">🎫</span>
                    <p class="mt-4 text-gray-500">Geen tickets gevonden</p>
                    @if(request()->hasAny(['search', 'evenement', 'status']))
                        <a href="{{ route('tickets.index') }}" class="mt-2 text-emerald-600 hover:text-emerald-800 font-medium">Reset filters</a>
                    @endif
                </div>
            @endif
        </div>

        @if($tickets->hasPages())
        <div class="bg-gray-50 px-6 py-4 border-t">
            {{ $tickets->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
