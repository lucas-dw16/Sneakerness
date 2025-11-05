@extends('layouts.app')

@section('title', 'Betaling Afronden')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-green-500 to-emerald-500 rounded-lg shadow-lg p-6 text-white">
        <h1 class="text-2xl font-bold mb-2">💳 Betaling Afronden</h1>
        <p class="text-green-100">Veilig en snel tickets kopen</p>
    </div>

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            <strong>❌ Fout:</strong> {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Bestelgegevens --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">📦 Bestelgegevens</h2>
                
                <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Evenement:</span>
                        <span class="font-bold text-gray-800">{{ $evenement->naam }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">📅 Datum:</span>
                        <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($evenement->datum)->format('d-m-Y') }}</span>
                    </div>
                    @if($evenement->locatie)
                        <div class="flex justify-between">
                            <span class="text-gray-600">📍 Locatie:</span>
                            <span class="font-medium text-gray-800">{{ $evenement->locatie }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between border-t pt-3">
                        <span class="text-gray-600">Aantal tickets:</span>
                        <span class="font-bold text-blue-600">{{ $aantal }}x</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Prijs per ticket:</span>
                        <span class="font-medium text-gray-800">€{{ number_format($prijsPerTicket, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- Betaalmethode --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">💳 Kies Betaalmethode</h2>
                <p class="text-sm text-gray-600 mb-4">⚠️ Dit is een <strong>simulatie</strong> - geen echte betaling</p>
                
                <form action="{{ route('payment.process', $evenement->id) }}" method="POST" id="paymentForm">
                    @csrf
                    <input type="hidden" name="aantal" value="{{ $aantal }}">
                    
                    <div class="space-y-3">
                        {{-- iDEAL --}}
                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-blue-50 transition-colors payment-option">
                            <input type="radio" name="payment_method" value="ideal" class="mr-3" required>
                            <div class="flex items-center justify-between w-full">
                                <div class="flex items-center space-x-3">
                                    <span class="text-3xl">🏦</span>
                                    <div>
                                        <p class="font-bold text-gray-800">iDEAL</p>
                                        <p class="text-xs text-gray-600">Betaal direct via je bank</p>
                                    </div>
                                </div>
                                <span class="text-green-600 font-medium text-sm">Meest gebruikt</span>
                            </div>
                        </label>

                        {{-- Creditcard --}}
                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-blue-50 transition-colors payment-option">
                            <input type="radio" name="payment_method" value="creditcard" class="mr-3" required>
                            <div class="flex items-center justify-between w-full">
                                <div class="flex items-center space-x-3">
                                    <span class="text-3xl">💳</span>
                                    <div>
                                        <p class="font-bold text-gray-800">Creditcard</p>
                                        <p class="text-xs text-gray-600">Visa, Mastercard, Amex</p>
                                    </div>
                                </div>
                            </div>
                        </label>

                        {{-- PayPal --}}
                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-blue-50 transition-colors payment-option">
                            <input type="radio" name="payment_method" value="paypal" class="mr-3" required>
                            <div class="flex items-center justify-between w-full">
                                <div class="flex items-center space-x-3">
                                    <span class="text-3xl">📱</span>
                                    <div>
                                        <p class="font-bold text-gray-800">PayPal</p>
                                        <p class="text-xs text-gray-600">Betaal met je PayPal account</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    @error('payment_method')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror

                    <div class="mt-6 flex space-x-3">
                        <a href="{{ route('events.show', $evenement->id) }}" 
                           class="flex-1 px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors text-center font-medium">
                            ← Terug
                        </a>
                        <button type="submit" 
                                id="submitBtn"
                                class="flex-1 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-bold">
                            💳 Betaal €{{ number_format($totaalPrijs, 2) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Totaal Sidebar --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">💰 Totaal Overzicht</h3>
                
                <div class="space-y-3 mb-4 pb-4 border-b">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">{{ $aantal }}x Tickets</span>
                        <span class="font-medium">€{{ number_format($prijsPerTicket * $aantal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Servicekosten</span>
                        <span class="font-medium text-green-600">€0,00</span>
                    </div>
                </div>
                
                <div class="flex justify-between items-center mb-6">
                    <span class="text-lg font-bold text-gray-800">Totaal</span>
                    <span class="text-2xl font-bold text-green-600">€{{ number_format($totaalPrijs, 2) }}</span>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm">
                    <p class="text-blue-800 font-medium mb-2">✅ Inclusief:</p>
                    <ul class="text-blue-700 space-y-1 text-xs">
                        <li>• Direct toegang tot evenement</li>
                        <li>• Email bevestiging</li>
                        <li>• QR code tickets</li>
                        <li>• Veilige betaling</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Trust Badges --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex flex-wrap items-center justify-center gap-6 text-sm text-gray-600">
            <div class="flex items-center space-x-2">
                <span class="text-xl">🔒</span>
                <span>SSL Beveiligd</span>
            </div>
            <div class="flex items-center space-x-2">
                <span class="text-xl">✅</span>
                <span>100% Veilig</span>
            </div>
            <div class="flex items-center space-x-2">
                <span class="text-xl">⚡</span>
                <span>Direct Geleverd</span>
            </div>
            <div class="flex items-center space-x-2">
                <span class="text-xl">💌</span>
                <span>Email Bevestiging</span>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="animate-pulse">⏳ Betaling verwerken...</span>';
});

// Highlight selected payment method
document.querySelectorAll('.payment-option input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.payment-option').forEach(option => {
            option.classList.remove('border-green-500', 'bg-green-50');
            option.classList.add('border-gray-200');
        });
        
        if (this.checked) {
            this.closest('.payment-option').classList.remove('border-gray-200');
            this.closest('.payment-option').classList.add('border-green-500', 'bg-green-50');
        }
    });
});
</script>
@endsection
