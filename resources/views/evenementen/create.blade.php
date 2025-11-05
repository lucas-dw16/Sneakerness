@extends('layouts.app')

@section('title', 'Nieuw Evenement')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6">
            <h2 class="text-2xl font-bold text-white">Nieuw Evenement Aanmaken</h2>
        </div>

        <form action="{{ route('evenementen.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="naam" class="block text-sm font-medium text-gray-700 mb-2">Naam *</label>
                    <input type="text" id="naam" name="naam" value="{{ old('naam') }}" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    @error('naam')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="locatie" class="block text-sm font-medium text-gray-700 mb-2">Locatie *</label>
                    <input type="text" id="locatie" name="locatie" value="{{ old('locatie') }}" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    @error('locatie')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="datum_start" class="block text-sm font-medium text-gray-700 mb-2">Start Datum *</label>
                    <input type="date" id="datum_start" name="datum_start" value="{{ old('datum_start') }}" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    @error('datum_start')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="datum_eind" class="block text-sm font-medium text-gray-700 mb-2">Eind Datum *</label>
                    <input type="date" id="datum_eind" name="datum_eind" value="{{ old('datum_eind') }}" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    @error('datum_eind')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select id="status" name="status" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="">Selecteer status</option>
                        <option value="gepland" {{ old('status') == 'gepland' ? 'selected' : '' }}>Gepland</option>
                        <option value="actief" {{ old('status') == 'actief' ? 'selected' : '' }}>Actief</option>
                        <option value="afgelopen" {{ old('status') == 'afgelopen' ? 'selected' : '' }}>Afgelopen</option>
                        <option value="geannuleerd" {{ old('status') == 'geannuleerd' ? 'selected' : '' }}>Geannuleerd</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="beschrijving" class="block text-sm font-medium text-gray-700 mb-2">Beschrijving</label>
                <textarea id="beschrijving" name="beschrijving" rows="4"
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">{{ old('beschrijving') }}</textarea>
                @error('beschrijving')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 pt-4 border-t">
                <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">
                    Evenement Aanmaken
                </button>
                <a href="{{ route('evenementen.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                    Annuleren
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
