@extends('layouts.app')

@section('title', 'Ticket Wijzigen')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 rounded-lg shadow-lg p-6 text-white">
        <h1 class="text-2xl font-bold mb-2">✏️ Ticket Wijzigen</h1>
        <p class="text-blue-100">Pas je ticketgegevens aan</p>
    </div>

    {{-- Ticket Details --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">🎟️ Ticket Informatie</h2>
        
        <div class="bg-gray-50 rounded-lg p-4 space-y-3 mb-6">
            <div class="flex justify-between">
                <span class="text-gray-600">Evenement:</span>
                <span class="font-bold text-gray-800">{{ $ticket->evenement->naam }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">📅 Datum:</span>
                <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($ticket->evenement->datum)->format('d-m-Y') }}</span>
            </div>
            @if($ticket->evenement->locatie)
                <div class="flex justify-between">
                    <span class="text-gray-600">📍 Locatie:</span>
                    <span class="font-medium text-gray-800">{{ $ticket->evenement->locatie }}</span>
                </div>
            @endif
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-600">Huidig aantal:</span>
                <span class="font-bold text-blue-600">{{ $ticket->aantal }}x</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Prijs per ticket:</span>
                <span class="font-medium text-gray-800">€{{ number_format($ticket->prijs, 2) }}</span>
            </div>
        </div>

        <form action="{{ route('tickets.update-own', $ticket) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="aantal" class="block text-sm font-medium text-gray-700 mb-2">Nieuw Aantal Tickets *</label>
                <input type="number" 
                       id="aantal" 
                       name="aantal" 
                       min="1" 
                       max="10" 
                       value="{{ old('aantal', $ticket->aantal) }}" 
                       required
                       onchange="updateTotal()"
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('aantal')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nieuwe totaalprijs --}}
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm font-medium text-gray-700">Nieuwe totaalprijs:</span>
                    <span id="totaal_prijs" class="text-2xl font-bold text-blue-600">€{{ number_format($ticket->totaal_prijs, 2) }}</span>
                </div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-sm text-yellow-800 font-medium mb-2">⚠️ Let op</p>
                <ul class="text-xs text-yellow-700 space-y-1 list-disc list-inside">
                    <li>Je kunt alleen het aantal tickets wijzigen</li>
                    <li>Bij meer tickets wordt het verschil automatisch berekend</li>
                    <li>Bij minder tickets wordt geen terugbetaling gedaan</li>
                    <li>Wijzigingen zijn niet meer mogelijk binnen 24 uur voor het evenement</li>
                    <li>Je ontvangt een bevestiging per email</li>
                </ul>
            </div>

            <div class="flex space-x-4">
                <a href="{{ route('tickets.my-tickets') }}" 
                   class="flex-1 px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors text-center font-medium">
                    ← Annuleren
                </a>
                <button type="submit" 
                        class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-bold">
                    💾 Wijzigingen Opslaan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function updateTotal() {
    const aantal = document.getElementById('aantal').value || {{ $ticket->aantal }};
    const prijsPerTicket = {{ $ticket->prijs }};
    const totaal = aantal * prijsPerTicket;
    document.getElementById('totaal_prijs').innerText = '€' + totaal.toFixed(2).replace('.', ',');
}
</script>
@endsection
