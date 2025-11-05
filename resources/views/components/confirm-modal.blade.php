@props([
    'name' => 'confirm-modal',
    'title' => 'Bevestiging',
    'message' => 'Weet je het zeker?',
    'confirmText' => 'Bevestigen',
    'cancelText' => 'Annuleren',
    'type' => 'danger', // danger, warning, info, success
    'icon' => null
])

@php
/**
 * Confirm Modal Component
 * 
 * Herbruikbare confirmation dialog voor destructieve acties
 * 
 * Props:
 * - name: Unieke modal identifier
 * - title: Modal titel
 * - message: Bevestigingsbericht
 * - confirmText: Tekst voor confirm button
 * - cancelText: Tekst voor cancel button
 * - type: danger (red), warning (yellow), info (blue), success (green)
 * - icon: Custom icon (optioneel)
 * 
 * Usage:
 * <x-confirm-modal 
 *     name="delete-user" 
 *     title="Gebruiker Verwijderen"
 *     message="Weet je zeker dat je deze gebruiker wilt verwijderen?"
 *     type="danger"
 * >
 *     <x-slot name="action">
 *         <form method="POST" action="...">
 *             @csrf
 *             @method('DELETE')
 *             <button type="submit">Verwijderen</button>
 *         </form>
 *     </x-slot>
 * </x-confirm-modal>
 * 
 * Open: @click="$dispatch('open-modal', 'delete-user')"
 */

$colors = [
    'danger' => [
        'bg' => 'bg-red-100',
        'icon' => 'text-red-600',
        'button' => 'bg-red-600 hover:bg-red-700 focus:ring-red-500',
    ],
    'warning' => [
        'bg' => 'bg-yellow-100',
        'icon' => 'text-yellow-600',
        'button' => 'bg-yellow-600 hover:bg-yellow-700 focus:ring-yellow-500',
    ],
    'info' => [
        'bg' => 'bg-blue-100',
        'icon' => 'text-blue-600',
        'button' => 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500',
    ],
    'success' => [
        'bg' => 'bg-green-100',
        'icon' => 'text-green-600',
        'button' => 'bg-green-600 hover:bg-green-700 focus:ring-green-500',
    ],
];

$config = $colors[$type];

$defaultIcons = [
    'danger' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
    'warning' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
    'info' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    'success' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
];

$iconPath = $icon ?? $defaultIcons[$type];
@endphp

<x-modal :name="$name" max-width="md">
    <div class="p-6">
        <!-- Icon -->
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full {{ $config['bg'] }} mb-4">
            <svg class="h-10 w-10 {{ $config['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                {!! $iconPath !!}
            </svg>
        </div>

        <!-- Title -->
        <div class="text-center mb-4">
            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $title }}</h3>
            <p class="text-gray-600">{{ $message }}</p>
        </div>

        <!-- Custom Content (optioneel) -->
        @if(isset($content))
            <div class="mt-4">
                {{ $content }}
            </div>
        @endif

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-3 mt-6">
            <!-- Cancel Button -->
            <button
                type="button"
                @click="$dispatch('close-modal', '{{ $name }}')"
                class="flex-1 inline-flex justify-center items-center px-4 py-3 bg-gray-100 border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition"
            >
                {{ $cancelText }}
            </button>

            <!-- Confirm Button (from slot) -->
            @if(isset($action))
                <div class="flex-1" @click="$dispatch('close-modal', '{{ $name }}')">
                    {{ $action }}
                </div>
            @else
                <button
                    type="button"
                    @click="$dispatch('close-modal', '{{ $name }}')"
                    class="flex-1 inline-flex justify-center items-center px-4 py-3 {{ $config['button'] }} border border-transparent rounded-lg font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 transition shadow-lg"
                >
                    {{ $confirmText }}
                </button>
            @endif
        </div>
    </div>
</x-modal>
