@extends('layouts.app')

@section('title', 'Stand Bewerken')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-6">
            <h2 class="text-2xl font-bold text-white">Stand Bewerken: {{ $stand->stand_type }}</h2>
        </div>

        <form action="{{ route('stands.update', $stand) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="evenement_id" class="block text-sm font-medium text-gray-700 mb-2">Evenement *</label>
                    <select id="evenement_id" name="evenement_id" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Selecteer evenement</option>
                        @foreach(\App\Models\Evenement::where('is_actief', true)->get() as $evenement)
                            <option value="{{ $evenement->id }}" {{ old('evenement_id', $stand->evenement_id) == $evenement->id ? 'selected' : '' }}>
                                {{ $evenement->naam }}
                            </option>
                        @endforeach
                    </select>
                    @error('evenement_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="verkoper_id" class="block text-sm font-medium text-gray-700 mb-2">Verkoper</label>
                    <select id="verkoper_id" name="verkoper_id"
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Geen verkoper (beschikbaar)</option>
                        @foreach(\App\Models\Verkoper::where('is_actief', true)->get() as $verkoper)
                            <option value="{{ $verkoper->id }}" {{ old('verkoper_id', $stand->verkoper_id) == $verkoper->id ? 'selected' : '' }}>
                                {{ $verkoper->naam }}
                            </option>
                        @endforeach
                    </select>
                    @error('verkoper_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stand_type" class="block text-sm font-medium text-gray-700 mb-2">Stand Type *</label>
                    <select id="stand_type" name="stand_type" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Selecteer type</option>
                        <option value="A" {{ old('stand_type', $stand->stand_type) == 'A' ? 'selected' : '' }}>Type A</option>
                        <option value="AA" {{ old('stand_type', $stand->stand_type) == 'AA' ? 'selected' : '' }}>Type AA</option>
                        <option value="AA+" {{ old('stand_type', $stand->stand_type) == 'AA+' ? 'selected' : '' }}>Type AA+</option>
                    </select>
                    @error('stand_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="prijs" class="block text-sm font-medium text-gray-700 mb-2">Prijs (€) *</label>
                    <input type="number" id="prijs" name="prijs" value="{{ old('prijs', $stand->prijs) }}" step="0.01" min="0" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('prijs')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" id="verhuurd_status" name="verhuurd_status" value="1" 
                            {{ old('verhuurd_status', $stand->verhuurd_status) ? 'checked' : '' }}
                            class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">Verhuurd</span>
                    </label>
                    @error('verhuurd_status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="opmerking" class="block text-sm font-medium text-gray-700 mb-2">Opmerking</label>
                <textarea id="opmerking" name="opmerking" rows="4"
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('opmerking', $stand->opmerking) }}</textarea>
                @error('opmerking')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 pt-4 border-t">
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                    Wijzigingen Opslaan
                </button>
                <a href="{{ route('stands.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                    Annuleren
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
