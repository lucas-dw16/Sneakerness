@extends('layouts.app')

@section('title', 'Handmatig Ticket Uitgeven')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-500 to-green-600 p-6">
            <h2 class="text-2xl font-bold text-white">Handmatig Ticket Uitgeven</h2>
            <p class="text-emerald-50 text-sm mt-1">Voor telefoon/balie verkopen of handmatige correcties</p>
        </div>

        <form action="{{ route('tickets.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            {{-- Bezoeker & Evenement --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="bezoeker_id" class="block text-sm font-medium text-gray-700 mb-2">Bezoeker *</label>
                    <select id="bezoeker_id" name="bezoeker_id" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        <option value="">Selecteer bezoeker</option>
                        @foreach($bezoekers as $bezoeker)
                            <option value="{{ $bezoeker->id }}" {{ old('bezoeker_id') == $bezoeker->id ? 'selected' : '' }}>
                                {{ $bezoeker->naam }} - {{ $bezoeker->email }}
                            </option>
                        @endforeach
                    </select>
                    @error('bezoeker_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="evenement_id" class="block text-sm font-medium text-gray-700 mb-2">Evenement *</label>
                    <select id="evenement_id" name="evenement_id" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        <option value="">Selecteer evenement</option>
                        @foreach($evenementen as $evenement)
                            <option value="{{ $evenement->id }}" {{ old('evenement_id') == $evenement->id ? 'selected' : '' }}>
                                {{ $evenement->naam }} - {{ \Carbon\Carbon::parse($evenement->datum)->format('d-m-Y') }}
                            </option>
                        @endforeach
                    </select>
                    @error('evenement_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Aantal & Prijs --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="aantal" class="block text-sm font-medium text-gray-700 mb-2">Aantal Tickets *</label>
                    <input type="number" id="aantal" name="aantal" value="{{ old('aantal', 1) }}" min="1" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                        placeholder="1">
                    @error('aantal')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="prijs" class="block text-sm font-medium text-gray-700 mb-2">Prijs per Ticket (€) *</label>
                    <input type="number" id="prijs" name="prijs" value="{{ old('prijs', '0.00') }}" min="0" step="0.01" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                        placeholder="25.00">
                    <p class="mt-1 text-xs text-gray-500">Vul 0 in voor gratis tickets</p>
                    @error('prijs')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Status & Tijdslot --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select id="status" name="status" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        @foreach(\App\Models\Ticket::getStatuses() as $value => $label)
                            <option value="{{ $value }}" {{ old('status', 'wacht_op_betaling') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tijdslot" class="block text-sm font-medium text-gray-700 mb-2">Tijdslot (optioneel)</label>
                    <input type="text" id="tijdslot" name="tijdslot" value="{{ old('tijdslot') }}"
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                        placeholder="Bijv: 14:00-16:00">
                    <p class="mt-1 text-xs text-gray-500">Laat leeg als niet van toepassing</p>
                    @error('tijdslot')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Betaling Details --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="betaling_methode" class="block text-sm font-medium text-gray-700 mb-2">Betaling Methode (optioneel)</label>
                    <select id="betaling_methode" name="betaling_methode"
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        <option value="">Selecteer methode</option>
                        <option value="ideal" {{ old('betaling_methode') === 'ideal' ? 'selected' : '' }}>iDEAL</option>
                        <option value="creditcard" {{ old('betaling_methode') === 'creditcard' ? 'selected' : '' }}>Creditcard</option>
                        <option value="contant" {{ old('betaling_methode') === 'contant' ? 'selected' : '' }}>Contant</option>
                        <option value="pin" {{ old('betaling_methode') === 'pin' ? 'selected' : '' }}>PIN</option>
                        <option value="bankoverschrijving" {{ old('betaling_methode') === 'bankoverschrijving' ? 'selected' : '' }}>Bankoverschrijving</option>
                    </select>
                    @error('betaling_methode')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="transactie_id" class="block text-sm font-medium text-gray-700 mb-2">Transactie ID (optioneel)</label>
                    <input type="text" id="transactie_id" name="transactie_id" value="{{ old('transactie_id') }}"
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                        placeholder="TXN-12345678">
                    @error('transactie_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Interne Notitie --}}
            <div>
                <label for="interne_notitie" class="block text-sm font-medium text-gray-700 mb-2">Interne Notitie (optioneel)</label>
                <textarea id="interne_notitie" name="interne_notitie" rows="4"
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                    placeholder="Bijv: Gekocht via telefoon, speciale aanvraag, etc...">{{ old('interne_notitie') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Alleen zichtbaar voor organisatoren, niet voor bezoekers</p>
                @error('interne_notitie')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Bevestiging Checkbox --}}
            <div class="flex items-center bg-blue-50 p-4 rounded-lg border border-blue-200">
                <input type="checkbox" id="verstuur_bevestiging" name="verstuur_bevestiging" value="1" {{ old('verstuur_bevestiging') ? 'checked' : '' }}
                    class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                <label for="verstuur_bevestiging" class="ml-3 text-sm font-medium text-gray-700">
                    Verstuur bevestigingsmail naar bezoeker
                </label>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-4 pt-4 border-t">
                <button type="submit" class="px-6 py-3 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition">
                    Ticket Uitgeven
                </button>
                <a href="{{ route('tickets.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                    Annuleren
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
