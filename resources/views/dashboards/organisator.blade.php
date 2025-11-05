@extends('layouts.app')

@section('title', '🧑‍💼 Organisator Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Welkom terug, {{ $user->name }}!</h1>
        <p class="text-indigo-100">Organisator Dashboard - Volledig overzicht en beheer</p>
    </div>

    {{-- Statistieken Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Evenementen --}}
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="h-12 w-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="text-green-600 text-sm font-semibold">{{ $data['actieve_evenementen'] }} actief</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $data['total_evenementen'] }}</h3>
            <p class="text-gray-600 text-sm">Totaal Evenementen</p>
            <a href="{{ route('evenementen.index') }}" class="mt-4 inline-flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium">
                Beheer evenementen →
            </a>
        </div>

        {{-- Tickets --}}
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="h-12 w-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                </div>
                <span class="text-green-600 text-sm font-semibold">{{ $data['verkochte_tickets'] }} verkocht</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $data['total_tickets'] }}</h3>
            <p class="text-gray-600 text-sm">Totaal Tickets</p>
            <a href="{{ route('tickets.index') }}" class="mt-4 inline-flex items-center text-green-600 hover:text-green-800 text-sm font-medium">
                Beheer tickets →
            </a>
        </div>

        {{-- Verkopers --}}
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="h-12 w-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <span class="text-green-600 text-sm font-semibold">{{ $data['actieve_verkopers'] }} actief</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $data['total_verkopers'] }}</h3>
            <p class="text-gray-600 text-sm">Totaal Verkopers</p>
            <a href="{{ route('verkopers.index') }}" class="mt-4 inline-flex items-center text-yellow-600 hover:text-yellow-800 text-sm font-medium">
                Beheer verkopers →
            </a>
        </div>

        {{-- Bezoekers --}}
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="h-12 w-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <span class="text-green-600 text-sm font-semibold">{{ $data['actieve_bezoekers'] }} actief</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-900">{{ $data['total_bezoekers'] }}</h3>
            <p class="text-gray-600 text-sm">Totaal Bezoekers</p>
            <p class="mt-4 text-xs text-gray-500 italic">Via tickets & evenementen</p>
        </div>
    </div>

    {{-- Stands Statistieken --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">🏬 Stands Overzicht</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Totaal stands:</span>
                    <span class="text-2xl font-bold text-gray-900">{{ $data['total_stands'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Verhuurd:</span>
                    <span class="text-xl font-semibold text-green-600">{{ $data['verhuurde_stands'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Beschikbaar:</span>
                    <span class="text-xl font-semibold text-blue-600">{{ $data['beschikbare_stands'] }}</span>
                </div>
            </div>
            <a href="{{ route('stands.index') }}" class="mt-4 inline-flex items-center text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                Beheer stands →
            </a>
        </div>

        {{-- Stands per Event --}}
        <div class="bg-white rounded-xl shadow-lg p-6 lg:col-span-2">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">📊 Actieve Stands per Event</h3>
            <div class="space-y-3">
                @forelse($data['stands_per_event'] as $event)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{{ $event->naam }}</p>
                            <p class="text-sm text-gray-600">{{ $event->locatie }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-indigo-600">{{ $event->stands_count }}</p>
                            <p class="text-xs text-gray-500">stands</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Geen actieve evenementen</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Tickets per Dag Grafiek --}}
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">📈 Verkochte Tickets (Laatste 7 dagen)</h3>
        <div class="h-64">
            <canvas id="ticketsChart"></canvas>
        </div>
    </div>

    {{-- Recente Activiteit --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recente Tickets --}}
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">🎟️ Recente Tickets</h3>
            <div class="space-y-3">
                @forelse($data['recente_tickets'] as $ticket)
                    <div class="flex items-center justify-between p-3 border-l-4 border-green-500 bg-gray-50">
                        <div>
                            <p class="font-medium text-gray-900">{{ $ticket->bezoeker->naam ?? 'Onbekend' }}</p>
                            <p class="text-sm text-gray-600">{{ $ticket->evenement->naam ?? 'Geen event' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-green-600">
                                {{ $ticket->aantal ?? 1 }}x
                                @if($ticket->prijs)
                                    • €{{ number_format($ticket->totaal_prijs, 2) }}
                                @endif
                            </p>
                            <p class="text-xs text-gray-500">{{ $ticket->datum_aangemaakt ? $ticket->datum_aangemaakt->diffForHumans() : '-' }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Geen recente tickets</p>
                @endforelse
            </div>
        </div>

        {{-- Recente Verkopers --}}
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">🧢 Nieuwe Verkopers</h3>
            <div class="space-y-3">
                @forelse($data['recente_verkopers'] as $verkoper)
                    <div class="flex items-center justify-between p-3 border-l-4 border-yellow-500 bg-gray-50">
                        <div>
                            <p class="font-medium text-gray-900">{{ $verkoper->naam }}</p>
                            <p class="text-sm text-gray-600">{{ $verkoper->verkoopt_soort ?? 'Geen type' }}</p>
                        </div>
                        <p class="text-xs text-gray-500">{{ $verkoper->datum_aangemaakt->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Geen nieuwe verkopers</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('ticketsChart').getContext('2d');
    const ticketsData = @json($data['tickets_per_dag']);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ticketsData.map(d => new Date(d.datum).toLocaleDateString('nl-NL', { month: 'short', day: 'numeric' })),
            datasets: [{
                label: 'Verkochte Tickets',
                data: ticketsData.map(d => d.aantal),
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                borderColor: 'rgb(99, 102, 241)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: 'rgb(99, 102, 241)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgb(99, 102, 241)',
                    borderWidth: 1,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection
