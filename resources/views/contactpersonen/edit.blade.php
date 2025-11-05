@extends('layouts.app')

@section('title', 'Contactpersoon Bewerken')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-teal-500 to-cyan-600 p-6">
            <h2 class="text-2xl font-bold text-white">Contactpersoon Bewerken: {{ $contactpersoon->naam }}</h2>
        </div>

        <form action="{{ route('contactpersonen.update', $contactpersoon) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="naam" class="block text-sm font-medium text-gray-700 mb-2">Naam *</label>
                    <input type="text" id="naam" name="naam" value="{{ old('naam', $contactpersoon->naam) }}" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                    @error('naam')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $contactpersoon->email) }}" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="telefoonnummer" class="block text-sm font-medium text-gray-700 mb-2">Telefoonnummer *</label>
                    <input type="tel" id="telefoonnummer" name="telefoonnummer" value="{{ old('telefoonnummer', $contactpersoon->telefoonnummer) }}" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                    @error('telefoonnummer')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="functie" class="block text-sm font-medium text-gray-700 mb-2">Functie</label>
                    <input type="text" id="functie" name="functie" value="{{ old('functie', $contactpersoon->functie) }}"
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                    @error('functie')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" id="is_actief" name="is_actief" value="1" 
                            {{ old('is_actief', $contactpersoon->is_actief) ? 'checked' : '' }}
                            class="w-5 h-5 text-teal-600 border-gray-300 rounded focus:ring-teal-500">
                        <span class="text-sm font-medium text-gray-700">Actief</span>
                    </label>
                    @error('is_actief')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="opmerking" class="block text-sm font-medium text-gray-700 mb-2">Opmerking</label>
                <textarea id="opmerking" name="opmerking" rows="4"
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">{{ old('opmerking', $contactpersoon->opmerking) }}</textarea>
                @error('opmerking')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 pt-4 border-t">
                <button type="submit" class="px-6 py-3 bg-teal-600 text-white font-semibold rounded-lg hover:bg-teal-700 transition">
                    Wijzigingen Opslaan
                </button>
                <a href="{{ route('contactpersonen.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                    Annuleren
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
