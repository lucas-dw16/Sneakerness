@props([
    'trigger' => 'confirm-dialog',
    'title' => 'Weet je het zeker?',
    'message' => 'Deze actie kan niet ongedaan worden gemaakt.',
    'confirmText' => 'Bevestigen',
    'cancelText' => 'Annuleren',
    'confirmColor' => 'orange', // orange, red, blue, green
    'icon' => 'warning' // warning, danger, info, question
])

@php
/**
 * Custom Confirm Dialog Component
 * 
 * Mooie custom bevestigingsdialog ter vervanging van browser confirm()
 * Gebruikt Alpine.js voor interactiviteit
 * 
 * Props:
 * - trigger: Unique ID voor deze dialog
 * - title: Dialog titel
 * - message: Bevestigingsbericht
 * - confirmText: Tekst voor bevestig button
 * - cancelText: Tekst voor annuleer button
 * - confirmColor: orange, red, blue, green
 * - icon: warning, danger, info, question
 * 
 * Usage:
 * <x-confirm-dialog 
 *     trigger="cancel-reservation"
 *     title="Reservering Annuleren"
 *     message="Weet je zeker dat je deze reservering wilt annuleren?"
 *     confirmText="Ja, Annuleren"
 *     confirmColor="orange"
 * />
 * 
 * Trigger: @click="$dispatch('open-confirm', 'cancel-reservation')"
 * On confirm: Listen to 'confirmed-cancel-reservation' event
 */

$iconPaths = [
    'warning' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
    'danger' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    'info' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    'question' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
];

$colors = [
    'orange' => [
        'bg' => 'bg-orange-100',
        'icon' => 'text-orange-600',
        'button' => 'bg-orange-600 hover:bg-orange-700 focus:ring-orange-500',
    ],
    'red' => [
        'bg' => 'bg-red-100',
        'icon' => 'text-red-600',
        'button' => 'bg-red-600 hover:bg-red-700 focus:ring-red-500',
    ],
    'blue' => [
        'bg' => 'bg-blue-100',
        'icon' => 'text-blue-600',
        'button' => 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500',
    ],
    'green' => [
        'bg' => 'bg-green-100',
        'icon' => 'text-green-600',
        'button' => 'bg-green-600 hover:bg-green-700 focus:ring-green-500',
    ],
];

$color = $colors[$confirmColor] ?? $colors['orange'];
$iconPath = $iconPaths[$icon] ?? $iconPaths['warning'];
@endphp

<div
    x-data="{ show: false }"
    x-on:open-confirm.window="if ($event.detail === '{{ $trigger }}') show = true"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    class="fixed inset-0 z-50 overflow-y-auto"
    style="display: none;"
>
    <!-- Backdrop -->
    <div 
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity"
        @click="show = false"
    ></div>

    <!-- Dialog -->
    <div class="flex min-h-screen items-center justify-center p-4">
        <div
            x-show="show"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative bg-white rounded-2xl shadow-2xl max-w-xl w-full transform transition-all"
            @click.stop
        >
            <!-- Content -->
            <div class="p-8">
                <!-- Icon -->
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full {{ $color['bg'] }} mb-6">
                    <svg class="h-10 w-10 {{ $color['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $iconPath !!}
                    </svg>
                </div>

                <!-- Title & Message -->
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $title }}</h3>
                    <p class="text-base text-gray-600 leading-relaxed px-4">{{ $message }}</p>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col-reverse sm:flex-row gap-3">
                    <!-- Cancel Button -->
                    <button
                        type="button"
                        @click="show = false"
                        class="flex-1 inline-flex justify-center items-center px-6 py-3.5 bg-white border-2 border-gray-300 rounded-xl font-semibold text-gray-700 hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-all shadow-sm"
                    >
                        {{ $cancelText }}
                    </button>

                    <!-- Confirm Button -->
                    <button
                        type="button"
                        @click="show = false; $dispatch('confirmed-{{ $trigger }}')"
                        class="flex-1 inline-flex justify-center items-center px-6 py-3.5 {{ $color['button'] }} border border-transparent rounded-xl font-semibold text-white focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all shadow-lg"
                    >
                        {{ $confirmText }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
