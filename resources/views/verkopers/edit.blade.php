@extends('layouts.app')

@section('title', 'Verkoper Bewerken')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6">
            <h2 class="text-2xl font-bold text-white">Verkoper Bewerken: {{ $verkoper->naam }}</h2>
        </div>

        <form action="{{ route('verkopers.update', $verkoper) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="naam" class="block text-sm font-medium text-gray-700 mb-2">Naam *</label>
                    <input type="text" id="naam" name="naam" value="{{ old('naam', $verkoper->naam) }}" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    @error('naam')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="verkoopt_soort" class="block text-sm font-medium text-gray-700 mb-2">Verkoopt Soort *</label>
                    <input type="text" id="verkoopt_soort" name="verkoopt_soort" value="{{ old('verkoopt_soort', $verkoper->verkoopt_soort) }}" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    @error('verkoopt_soort')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stand_type" class="block text-sm font-medium text-gray-700 mb-2">Stand Type *</label>
                    <select id="stand_type" name="stand_type" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="">Selecteer type</option>
                        <option value="A" {{ old('stand_type', $verkoper->stand_type) == 'A' ? 'selected' : '' }}>Type A</option>
                        <option value="AA" {{ old('stand_type', $verkoper->stand_type) == 'AA' ? 'selected' : '' }}>Type AA</option>
                        <option value="AA+" {{ old('stand_type', $verkoper->stand_type) == 'AA+' ? 'selected' : '' }}>Type AA+</option>
                    </select>
                    @error('stand_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="dagen" class="block text-sm font-medium text-gray-700 mb-2">Dagen *</label>
                    <select id="dagen" name="dagen" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="">Selecteer dagen</option>
                        <option value="Een" {{ old('dagen', $verkoper->dagen) == 'Een' ? 'selected' : '' }}>Een dag</option>
                        <option value="Twee" {{ old('dagen', $verkoper->dagen) == 'Twee' ? 'selected' : '' }}>Twee dagen</option>
                    </select>
                    @error('dagen')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Logo URL</label>
                    <input type="url" id="logo" name="logo" value="{{ old('logo', $verkoper->logo) }}"
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    @error('logo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" id="speciale_status" name="speciale_status" value="1" 
                            {{ old('speciale_status', $verkoper->speciale_status) ? 'checked' : '' }}
                            class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        <span class="text-sm font-medium text-gray-700">⭐ Partner Status</span>
                    </label>
                    @error('speciale_status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="opmerking" class="block text-sm font-medium text-gray-700 mb-2">Opmerking</label>
                <textarea id="opmerking" name="opmerking" rows="4"
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">{{ old('opmerking', $verkoper->opmerking) }}</textarea>
                @error('opmerking')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 pt-4 border-t">
                <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">
                    Wijzigingen Opslaan
                </button>
                <a href="{{ route('verkopers.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                    Annuleren
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
