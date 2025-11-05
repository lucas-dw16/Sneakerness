@extends('layouts.app')

@section('title', 'Mijn Tickets')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-green-500 to-emerald-500 rounded-lg shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">🎟️ Mijn Tickets</h1>
        <p class="text-green-100">Overzicht van al je gekochte tickets - wijzig of annuleer indien nodig</p>
    </div>

    {{-- Statistieken --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-lg shadow-md p-4">
            <p class="text-gray-500 text-xs font-medium">Totaal</p>
            <p class="text-2xl font-bold text-gray-800">{{ $stats['totaal'] }}</p>
        </div>

        <div class="bg-yellow-50 rounded-lg shadow-md p-4">
            <p class="text-yellow-700 text-xs font-medium">Wacht op Betaling</p>
            <p class="text-2xl font-bold text-yellow-800">{{ $stats['wacht_op_betaling'] }}</p>
        </div>

        <div class="bg-green-50 rounded-lg shadow-md p-4">
            <p class="text-green-700 text-xs font-medium">Betaald</p>
            <p class="text-2xl font-bold text-green-800">{{ $stats['betaald'] }}</p>
        </div>

        <div class="bg-blue-50 rounded-lg shadow-md p-4">
            <p class="text-blue-700 text-xs font-medium">Actief</p>
            <p class="text-2xl font-bold text-blue-800">{{ $stats['actief'] }}</p>
        </div>

        <div class="bg-red-50 rounded-lg shadow-md p-4">
            <p class="text-red-700 text-xs font-medium">Geannuleerd</p>
            <p class="text-2xl font-bold text-red-800">{{ $stats['geannuleerd'] }}</p>
        </div>
    </div>

    {{-- Tickets List --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-800">Jouw Tickets</h2>
                <a href="{{ route('events.index') }}" 
                   class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium text-sm">
                    + Koop Meer Tickets
                </a>
            </div>
        </div>

        @if($tickets->isEmpty())
            <div class="p-12 text-center text-gray-500">
                <span class="text-6xl mb-4 block">🎟️</span>
                <p class="text-lg font-medium">Nog geen tickets</p>
                <p class="text-sm mt-2">Browse door evenementen en koop je eerste tickets!</p>
                <a href="{{ route('events.index') }}" 
                   class="inline-block mt-6 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium">
                    Bekijk Evenementen
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ticket #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Evenement</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aantal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prijs</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Datum Gekocht</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acties</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($tickets as $ticket)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="text-sm font-mono text-gray-600">#{{ $ticket->id }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-900">{{ $ticket->evenement->naam ?? 'Evenement verwijderd' }}</p>
                                @if($ticket->evenement && $ticket->evenement->datum)
                                    <p class="text-xs text-gray-500">📅 {{ \Carbon\Carbon::parse($ticket->evenement->datum)->format('d-m-Y') }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-sm font-bold rounded">
                                    {{ $ticket->aantal }}x
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm">
                                @if($ticket->prijs > 0)
                                    <span class="font-semibold text-green-600">€{{ number_format($ticket->totaal_prijs, 2, ',', '.') }}</span>
                                @else
                                    <span class="text-gray-400 text-xs">Nog niet bepaald</span>
                                @endif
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex flex-col space-y-1">
                                    @php
                                        $eventDate = $ticket->evenement ? \Carbon\Carbon::parse($ticket->evenement->datum) : null;
                                        $hoursUntilEvent = $eventDate ? now()->diffInHours($eventDate, false) : 0;
                                        $isEventInFuture = $eventDate ? $eventDate->isFuture() : false;
                                        
                                        $canModify = $ticket->status !== \App\Models\Ticket::STATUS_GEANNULEERD 
                                            && $eventDate
                                            && $isEventInFuture
                                            && $hoursUntilEvent >= 24;
                                    @endphp

                                    {{-- Debug Info (verwijder later) --}}
                                    <div class="text-xs text-gray-500 border border-gray-200 p-1 rounded">
                                        Status: {{ $ticket->status }}<br>
                                        Event: {{ $eventDate ? $eventDate->format('Y-m-d H:i') : 'geen' }}<br>
                                        Uren tot event: {{ $hoursUntilEvent }}<br>
                                        In toekomst: {{ $isEventInFuture ? 'ja' : 'nee' }}<br>
                                        Can modify: {{ $canModify ? 'JA' : 'NEE' }}
                                    </div>

                                    <div class="flex items-center space-x-2">
                                        {{-- Bepaal waarom het niet kan --}}
                                        @php
                                            $cannotModifyReason = null;
                                            if ($ticket->status === \App\Models\Ticket::STATUS_GEANNULEERD) {
                                                $cannotModifyReason = 'Dit ticket is al geannuleerd.';
                                            } elseif (!$eventDate || !$isEventInFuture) {
                                                $cannotModifyReason = 'Dit evenement is al afgelopen.';
                                            } elseif ($hoursUntilEvent < 24) {
                                                $cannotModifyReason = 'Je kunt je ticket niet meer wijzigen of annuleren binnen 24 uur voor het evenement. Het evenement begint over ' . round($hoursUntilEvent, 1) . ' uur.';
                                            }
                                        @endphp

                                        {{-- Wijzigen Button - Altijd zichtbaar --}}
                                        @if($canModify)
                                            <a href="{{ route('tickets.edit-own', $ticket) }}" 
                                               class="px-3 py-1 text-blue-600 hover:bg-blue-50 rounded font-medium text-sm border border-blue-300"
                                               title="Wijzigen">
                                                ✏️ Wijzig
                                            </a>
                                        @else
                                            <button 
                                                onclick="showCannotModifyPopup('{{ addslashes($cannotModifyReason) }}')"
                                                class="px-3 py-1 text-gray-400 hover:bg-gray-50 rounded font-medium text-sm border border-gray-300 cursor-not-allowed"
                                                title="Wijzigen niet mogelijk">
                                                ✏️ Wijzig
                                            </button>
                                        @endif

                                        {{-- Annuleren Button - Altijd zichtbaar --}}
                                        @if($canModify)
                                            <button 
                                                onclick="openCancelModal({{ $ticket->id }}, '{{ addslashes($ticket->evenement->naam ?? '') }}')"
                                                class="px-3 py-1 text-red-600 hover:bg-red-50 rounded font-medium text-sm border border-red-300"
                                                title="Annuleren">
                                                ❌ Annuleer
                                            </button>
                                        @else
                                            <button 
                                                onclick="showCannotModifyPopup('{{ addslashes($cannotModifyReason) }}')"
                                                class="px-3 py-1 text-gray-400 hover:bg-gray-50 rounded font-medium text-sm border border-gray-300 cursor-not-allowed"
                                                title="Annuleren niet mogelijk">
                                                ❌ Annuleer
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="p-6 border-t border-gray-200">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Annuleer Modal --}}
<div id="cancelModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full">
                <span class="text-2xl">⚠️</span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 text-center mt-4">Ticket Annuleren</h3>
            <p class="text-sm text-gray-500 text-center mt-2">
                Weet je zeker dat je dit ticket wilt annuleren?
            </p>
            <p class="text-sm font-bold text-gray-700 text-center mt-2" id="modalEventName"></p>
            
            <form id="cancelForm" method="POST" class="mt-4">
                @csrf
                @method('DELETE')
                
                <div class="mb-4">
                    <label for="annulering_reden" class="block text-sm font-medium text-gray-700 mb-2">
                        Reden (optioneel)
                    </label>
                    <textarea 
                        name="annulering_reden" 
                        id="annulering_reden" 
                        rows="3"
                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                        placeholder="Bijv: Kan niet meer aanwezig zijn..."></textarea>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
                    <p class="text-xs text-yellow-800">
                        ⚠️ Let op: Geannuleerde tickets kunnen niet worden hersteld. Je ontvangt een bevestiging per email.
                    </p>
                </div>

                <div class="flex space-x-3">
                    <button 
                        type="button" 
                        onclick="closeCancelModal()"
                        class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium">
                        Terug
                    </button>
                    <button 
                        type="submit"
                        class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-bold">
                        Annuleren
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openCancelModal(ticketId, eventName) {
    document.getElementById('cancelForm').action = '/tickets/' + ticketId + '/cancel-own';
    document.getElementById('modalEventName').textContent = eventName;
    document.getElementById('cancelModal').classList.remove('hidden');
}

function closeCancelModal() {
    document.getElementById('cancelModal').classList.add('hidden');
    document.getElementById('annulering_reden').value = '';
}

// Close modal on outside click
document.getElementById('cancelModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCancelModal();
    }
});

// Popup voor waarom ticket niet gewijzigd/geannuleerd kan worden
function showCannotModifyPopup(reason) {
    // Verwijder eventuele bestaande popup
    const existingPopup = document.getElementById('cannotModifyPopup');
    if (existingPopup) {
        existingPopup.remove();
    }

    // Maak nieuwe popup
    const popup = document.createElement('div');
    popup.id = 'cannotModifyPopup';
    popup.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 animate-fadeIn';
    popup.innerHTML = `
        <div class="bg-white rounded-lg shadow-2xl max-w-md w-full mx-4 animate-slideIn">
            <div class="p-6">
                <div class="flex items-center justify-center w-16 h-16 mx-auto bg-yellow-100 rounded-full mb-4">
                    <span class="text-4xl">🚫</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 text-center mb-3">
                    Actie Niet Mogelijk
                </h3>
                <p class="text-gray-700 text-center mb-6 leading-relaxed">
                    ${reason}
                </p>
                <button 
                    onclick="closeCannotModifyPopup()"
                    class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-bold text-lg">
                    Begrepen
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(popup);
    
    // Close on outside click
    popup.addEventListener('click', function(e) {
        if (e.target === popup) {
            closeCannotModifyPopup();
        }
    });
    
    // Close on Escape key
    document.addEventListener('keydown', function escapeHandler(e) {
        if (e.key === 'Escape') {
            closeCannotModifyPopup();
            document.removeEventListener('keydown', escapeHandler);
        }
    });
}

function closeCannotModifyPopup() {
    const popup = document.getElementById('cannotModifyPopup');
    if (popup) {
        popup.classList.add('animate-fadeOut');
        setTimeout(() => popup.remove(), 200);
    }
}
</script>

<style>
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from { 
        opacity: 0;
        transform: translateY(-20px) scale(0.95);
    }
    to { 
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
}

.animate-fadeIn {
    animation: fadeIn 0.2s ease-out;
}

.animate-slideIn {
    animation: slideIn 0.3s ease-out;
}

.animate-fadeOut {
    animation: fadeOut 0.2s ease-out;
}
</style>

@endsection
