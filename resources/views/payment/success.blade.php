@extends('layouts.app')

@section('title', 'Betaling Geslaagd!')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    {{-- Success Header --}}
    <div class="bg-gradient-to-r from-green-500 to-emerald-500 rounded-lg shadow-lg p-8 text-white text-center">
        <div class="text-6xl mb-4">✅</div>
        <h1 class="text-3xl font-bold mb-2">Betaling Geslaagd!</h1>
        <p class="text-green-100">Je tickets zijn nu actief en klaar voor gebruik</p>
    </div>

    {{-- Ticket Details --}}
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">🎟️ {{ $ticket->evenement->naam }}</h2>
            <p class="text-gray-600">Order #{{ $ticket->id }}</p>
        </div>

        <div class="bg-gray-50 rounded-lg p-6 space-y-4 mb-6">
            <div class="flex justify-between">
                <span class="text-gray-600">📅 Event Datum:</span>
                <span class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($ticket->evenement->datum)->format('d-m-Y') }}</span>
            </div>
            
            @if($ticket->evenement->locatie)
                <div class="flex justify-between">
                    <span class="text-gray-600">📍 Locatie:</span>
                    <span class="font-medium text-gray-800">{{ $ticket->evenement->locatie }}</span>
                </div>
            @endif

            <div class="flex justify-between border-t pt-4">
                <span class="text-gray-600">Aantal Tickets:</span>
                <span class="font-bold text-blue-600">{{ $ticket->aantal }}x</span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-600">Prijs per ticket:</span>
                <span class="font-medium text-gray-800">€{{ number_format($ticket->prijs, 2) }}</span>
            </div>

            <div class="flex justify-between border-t pt-4">
                <span class="text-lg font-bold text-gray-800">Totaal Betaald:</span>
                <span class="text-2xl font-bold text-green-600">€{{ number_format($ticket->totaal_prijs, 2) }}</span>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
            <p class="text-blue-800 font-medium mb-2">📧 Email Bevestiging</p>
            <p class="text-sm text-blue-700">
                Een bevestigingsmail met je tickets en QR code is verstuurd naar <strong>{{ auth()->user()->email }}</strong>
            </p>
        </div>

        {{-- Simulated QR Code --}}
        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center bg-gray-50">
            <p class="text-sm text-gray-600 mb-3">🎟️ Je Ticket QR Code</p>
            <div class="inline-block bg-white p-4 rounded-lg border-2 border-gray-200">
                <div class="w-48 h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center rounded">
                    <div class="text-center">
                        <p class="text-6xl mb-2">📱</p>
                        <p class="text-xs text-gray-600 font-mono">QR-{{ $ticket->id }}</p>
                    </div>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-3">Scan deze code bij de ingang</p>
        </div>

        {{-- Actions --}}
        <div class="mt-8 flex flex-col sm:flex-row gap-4">
            <a href="{{ route('tickets.my-tickets') }}" 
               class="flex-1 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-center font-bold">
                🎟️ Bekijk Mijn Tickets
            </a>
            <a href="{{ route('events.index') }}" 
               class="flex-1 px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors text-center font-medium">
                🎪 Meer Evenementen
            </a>
        </div>
    </div>

    {{-- Additional Info --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">📋 Wat nu?</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <span class="text-3xl block mb-2">📧</span>
                <p class="font-medium text-gray-800 mb-1">Check je Email</p>
                <p class="text-xs text-gray-600">Bevestiging met alle details</p>
            </div>
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <span class="text-3xl block mb-2">📱</span>
                <p class="font-medium text-gray-800 mb-1">QR Code Opslaan</p>
                <p class="text-xs text-gray-600">Bewaar voor bij de ingang</p>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <span class="text-3xl block mb-2">🎉</span>
                <p class="font-medium text-gray-800 mb-1">Geniet van het Event!</p>
                <p class="text-xs text-gray-600">We zien je daar!</p>
            </div>
        </div>
    </div>

    {{-- Demo Notice --}}
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
        <p class="text-yellow-800 font-medium">
            ⚠️ <strong>Demo Simulatie:</strong> Dit was een gesimuleerde betaling voor demonstratie doeleinden. 
            In productie wordt dit vervangen door een echte payment gateway (Mollie/Stripe).
        </p>
    </div>
</div>
@endsection
