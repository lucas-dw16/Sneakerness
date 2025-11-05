@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-700">Welkom terug, {{ $user->name }}!</h3>
            <p class="text-sm text-gray-500">{{ ucfirst($user->role) }} dashboard</p>
        </div>

                <!-- Statistics Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Evenementen -->
                    <div class="bg-blue-50 p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Totaal Evenementen</p>
                                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $data['total_evenementen'] }}</p>
                            </div>
                            <svg class="w-12 h-12 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        @if($user->isOrganisator())
                        <a href="{{ route('evenementen.index') }}" class="text-sm text-blue-600 hover:text-blue-800 mt-4 inline-block">Bekijk alle →</a>
                        @endif
                    </div>

                    <!-- Tickets -->
                    <div class="bg-green-50 p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Totaal Tickets</p>
                                <p class="text-3xl font-bold text-green-600 mt-2">{{ $data['total_tickets'] }}</p>
                            </div>
                            <svg class="w-12 h-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                            </svg>
                        </div>
                        <a href="{{ route('tickets.index') }}" class="text-sm text-green-600 hover:text-green-800 mt-4 inline-block">Bekijk alle →</a>
                    </div>

                    <!-- Bezoekers -->
                    <div class="bg-purple-50 p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Totaal Bezoekers</p>
                                <p class="text-3xl font-bold text-purple-600 mt-2">{{ $data['total_bezoekers'] }}</p>
                            </div>
                            <svg class="w-12 h-12 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        @if($user->isOrganisator())
                        <a href="{{ route('bezoekers.index') }}" class="text-sm text-purple-600 hover:text-purple-800 mt-4 inline-block">Bekijk alle →</a>
                        @endif
                    </div>

                    @if($user->isOrganisator())
                    <!-- Verkopers -->
                    <div class="bg-yellow-50 p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Totaal Verkopers</p>
                                <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $data['total_verkopers'] }}</p>
                            </div>
                            <svg class="w-12 h-12 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </div>
                        <a href="{{ route('verkopers.index') }}" class="text-sm text-yellow-600 hover:text-yellow-800 mt-4 inline-block">Bekijk alle →</a>
                    </div>

                    <!-- Stands -->
                    <div class="bg-red-50 p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Totaal Stands</p>
                                <p class="text-3xl font-bold text-red-600 mt-2">{{ $data['total_stands'] }}</p>
                            </div>
                            <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <a href="{{ route('stands.index') }}" class="text-sm text-red-600 hover:text-red-800 mt-4 inline-block">Bekijk alle →</a>
                    </div>

                    <!-- Verhuurde Stands -->
                    <div class="bg-indigo-50 p-6 rounded-lg shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Verhuurde Stands</p>
                                <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $data['verhuurde_stands'] }}</p>
                                <p class="text-xs text-gray-500 mt-1">van {{ $data['total_stands'] }} totaal</p>
                            </div>
                            <svg class="w-12 h-12 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Quick Actions -->
                @if($user->isOrganisator())
                <div class="mt-8">
                    <h3 class="text-lg font-semibold mb-4">Snelle Acties</h3>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('evenementen.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                            + Nieuw Evenement
                        </a>
                        <a href="{{ route('verkopers.create') }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700">
                            + Nieuwe Verkoper
                        </a>
                        <a href="{{ route('stands.create') }}" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                            + Nieuwe Stand
                        </a>
                        <a href="{{ route('prijzen.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                            + Nieuwe Prijs
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
@endsection
