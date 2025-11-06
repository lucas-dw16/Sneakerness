@extends('layouts.app')

@section('title', '💳 Betaling Stand')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl shadow-2xl p-8 text-white">
        <div class="flex items-center mb-4">
            <a href="{{ route('stands.beschikbaar') }}" class="mr-4 hover:bg-white/20 p-2 rounded-lg transition">
                ← Terug
            </a>
            <h1 class="text-3xl font-bold">💳 Betaling Stand Reservering</h1>
        </div>
        <p class="text-green-100">Voltooi je betaling om de stand te reserveren</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Order Summary --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Stand Details --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <span class="mr-2">🏬</span> Stand Details
                </h2>
                
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg p-6 border-2 border-green-200">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">{{ $reservering['stand_nummer'] }}</h3>
                            <p class="text-gray-600 mt-1">{{ $reservering['evenement_naam'] }}</p>
                            @if($stand->evenement)
                                <p class="text-sm text-gray-500 mt-1">
                                    📅 {{ \Carbon\Carbon::parse($stand->evenement->datum)->format('d F Y') }}
                                </p>
                            @endif
                        </div>
                        <div class="bg-green-600 text-white px-4 py-2 rounded-lg">
                            <p class="text-sm">Stand Type</p>
                            <p class="text-2xl font-bold">{{ $stand->stand_type }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-4 pt-4 border-t border-green-200">
                        @if($stand->locatie)
                            <div>
                                <p class="text-sm text-gray-600">📍 Locatie</p>
                                <p class="font-medium text-gray-800">{{ $stand->locatie }}</p>
                            </div>
                        @endif
                        @if($stand->grootte)
                            <div>
                                <p class="text-sm text-gray-600">📏 Grootte</p>
                                <p class="font-medium text-gray-800">{{ $stand->grootte }}</p>
                            </div>
                        @endif
                    </div>

                    @if($stand->opmerking)
                        <div class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-3">
                            <p class="text-xs text-blue-700">
                                <span class="font-bold">ℹ️ Info:</span> {{ $stand->opmerking }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Payment Method Selection --}}
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <span class="mr-2">💳</span> Betaalmethode
                </h2>

                <form method="POST" action="{{ route('payment.stand.process', $stand->id) }}" id="payment-form">
                    @csrf
                    
                    <div class="space-y-3">
                        {{-- iDEAL --}}
                        <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-green-500 hover:bg-green-50 transition">
                            <input type="radio" name="payment_method" value="ideal" class="w-5 h-5 text-green-600" checked required>
                            <div class="ml-4 flex-1">
                                <p class="font-bold text-gray-800">iDEAL</p>
                                <p class="text-sm text-gray-600">Betaal veilig met je bank</p>
                            </div>
                            <span class="text-3xl">🏦</span>
                        </label>

                        {{-- Credit Card --}}
                        <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-green-500 hover:bg-green-50 transition">
                            <input type="radio" name="payment_method" value="creditcard" class="w-5 h-5 text-green-600" required>
                            <div class="ml-4 flex-1">
                                <p class="font-bold text-gray-800">Creditcard</p>
                                <p class="text-sm text-gray-600">Visa, Mastercard, American Express</p>
                            </div>
                            <span class="text-3xl">💳</span>
                        </label>

                        {{-- PayPal --}}
                        <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-green-500 hover:bg-green-50 transition">
                            <input type="radio" name="payment_method" value="paypal" class="w-5 h-5 text-green-600" required>
                            <div class="ml-4 flex-1">
                                <p class="font-bold text-gray-800">PayPal</p>
                                <p class="text-sm text-gray-600">Betaal met je PayPal account</p>
                            </div>
                            <span class="text-3xl">🅿️</span>
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <div class="mt-6">
                        <button type="submit" 
                                class="w-full px-6 py-4 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-bold rounded-xl hover:from-green-700 hover:to-emerald-700 transition shadow-lg hover:shadow-xl text-lg">
                            🔒 Betaal €{{ number_format($reservering['prijs'], 2) }}
                        </button>
                    </div>

                    {{-- Disclaimer --}}
                    <p class="text-xs text-gray-500 text-center mt-4">
                        ℹ️ Dit is een gedemo-leerde betaling. Geen echt geld wordt verwerkt.
                    </p>
                </form>
            </div>

            {{-- Security Notice --}}
            <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-4">
                <div class="flex items-start">
                    <span class="text-2xl mr-3">🔒</span>
                    <div>
                        <h4 class="font-bold text-blue-900 mb-1">Veilige Betaling</h4>
                        <p class="text-sm text-blue-700">
                            Je betaalgegevens worden versleuteld en veilig verwerkt via onze gecertificeerde payment provider.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Price Summary Sidebar --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg p-6 sticky top-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">📊 Overzicht</h3>
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-600">
                        <span>Stand Prijs</span>
                        <span class="font-medium">€{{ number_format($reservering['prijs'], 2) }}</span>
                    </div>
                    
                    <div class="flex justify-between text-gray-600">
                        <span>Servicekosten</span>
                        <span class="font-medium">€0,00</span>
                    </div>
                    
                    <div class="flex justify-between text-gray-600">
                        <span>BTW (21%)</span>
                        <span class="font-medium">Incl.</span>
                    </div>

                    <div class="border-t-2 border-gray-300 pt-3 mt-3">
                        <div class="flex justify-between items-baseline">
                            <span class="text-lg font-bold text-gray-800">Totaal</span>
                            <span class="text-3xl font-bold text-green-600">€{{ number_format($reservering['prijs'], 2) }}</span>
                        </div>
                    </div>
                </div>

                {{-- Verkoper Info --}}
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-2">Gereserveerd voor</p>
                    <p class="font-bold text-gray-800">{{ $verkoper->naam }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ auth()->user()->email }}</p>
                </div>

                {{-- Benefits --}}
                <div class="mt-6 space-y-3">
                    <div class="flex items-start text-sm">
                        <span class="mr-2">✅</span>
                        <span class="text-gray-700">Direct bevestiging per email</span>
                    </div>
                    <div class="flex items-start text-sm">
                        <span class="mr-2">✅</span>
                        <span class="text-gray-700">Stand direct gereserveerd</span>
                    </div>
                    <div class="flex items-start text-sm">
                        <span class="mr-2">✅</span>
                        <span class="text-gray-700">Veilige betaling gegarandeerd</span>
                    </div>
                    <div class="flex items-start text-sm">
                        <span class="mr-2">✅</span>
                        <span class="text-gray-700">24/7 support beschikbaar</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Add loading state when form is submitted
document.getElementById('payment-form').addEventListener('submit', function(e) {
    const button = this.querySelector('button[type="submit"]');
    button.disabled = true;
    button.innerHTML = '⏳ Verwerken...';
});
</script>
@endsection
