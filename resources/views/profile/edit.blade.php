@extends('layouts.app')

@section('title', 'Mijn Profiel')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 rounded-lg shadow-lg p-6 text-white">
        <h1 class="text-2xl font-bold mb-2">👤 Mijn Profiel</h1>
        <p class="text-blue-100">Beheer je persoonlijke gegevens en instellingen</p>
    </div>

    {{-- Profiel Informatie --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">📋 Persoonlijke Gegevens</h2>
        
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Naam *</label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name', $user->name) }}" 
                       required
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email', $user->email) }}" 
                       required
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-blue-800">
                    <strong>📧 Let op:</strong> Als je je email wijzigt, gebruik dan dit nieuwe adres om in te loggen.
                </p>
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    💾 Gegevens Opslaan
                </button>
            </div>
        </form>
    </div>

    {{-- Wachtwoord Wijzigen --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">🔐 Wachtwoord Wijzigen</h2>
        
        <form action="{{ route('profile.update-password') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Huidig Wachtwoord *</label>
                <input type="password" 
                       id="current_password" 
                       name="current_password" 
                       required
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('current_password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Nieuw Wachtwoord *</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       required
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="text-xs text-gray-500 mt-1">Minimaal 8 karakters</p>
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Bevestig Nieuw Wachtwoord *</label>
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       required
                       class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-sm text-yellow-800">
                    <strong>⚠️ Let op:</strong> Na het wijzigen van je wachtwoord moet je opnieuw inloggen.
                </p>
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors font-medium">
                    🔑 Wachtwoord Wijzigen
                </button>
            </div>
        </form>
    </div>

    {{-- Account Info --}}
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">ℹ️ Account Informatie</h2>
        
        <div class="space-y-3 text-sm">
            <div class="flex justify-between py-2 border-b">
                <span class="text-gray-600">Account Type:</span>
                <span class="font-medium text-gray-800">{{ ucfirst($user->role) }}</span>
            </div>
            <div class="flex justify-between py-2 border-b">
                <span class="text-gray-600">Account Status:</span>
                <span class="font-medium {{ $user->is_actief ? 'text-green-600' : 'text-red-600' }}">
                    {{ $user->is_actief ? '✅ Actief' : '❌ Inactief' }}
                </span>
            </div>
            <div class="flex justify-between py-2">
                <span class="text-gray-600">Lid sinds:</span>
                <span class="font-medium text-gray-800">{{ $user->created_at->format('d-m-Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="{{ route('dashboard') }}" 
           class="flex items-center justify-center p-4 bg-white rounded-lg shadow-md hover:shadow-lg transition-all border-2 border-gray-200 hover:border-blue-500">
            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="font-medium text-gray-700">Terug naar Dashboard</span>
        </a>
        
        <a href="{{ route('tickets.my-tickets') }}" 
           class="flex items-center justify-center p-4 bg-white rounded-lg shadow-md hover:shadow-lg transition-all border-2 border-gray-200 hover:border-green-500">
            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
            </svg>
            <span class="font-medium text-gray-700">Mijn Tickets</span>
        </a>
    </div>
</div>
@endsection
