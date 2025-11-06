@props([
    'type' => 'success', // success, error, warning, info
    'message' => '',
    'duration' => 5000 // milliseconds
])

@php
/**
 * Toast Notification Component
 * 
 * Mooie toast notifications die automatisch verdwijnen na 5 seconden
 * Met animated progress bar die aftelt
 * 
 * Props:
 * - type: success (green), error (red), warning (yellow), info (blue)
 * - message: De te tonen melding
 * - duration: Hoe lang toast zichtbaar blijft (default: 5000ms = 5 sec)
 * 
 * Usage in Blade:
 * <x-toast type="success" message="Stand succesvol gereserveerd!" />
 * <x-toast type="error" message="Er ging iets mis!" />
 */

$config = [
    'success' => [
        'bg' => 'bg-green-50',
        'border' => 'border-green-500',
        'text' => 'text-green-800',
        'icon_bg' => 'bg-green-100',
        'icon_color' => 'text-green-500',
        'progress' => 'bg-green-500',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    ],
    'error' => [
        'bg' => 'bg-red-50',
        'border' => 'border-red-500',
        'text' => 'text-red-800',
        'icon_bg' => 'bg-red-100',
        'icon_color' => 'text-red-500',
        'progress' => 'bg-red-500',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    ],
    'warning' => [
        'bg' => 'bg-yellow-50',
        'border' => 'border-yellow-500',
        'text' => 'text-yellow-800',
        'icon_bg' => 'bg-yellow-100',
        'icon_color' => 'text-yellow-500',
        'progress' => 'bg-yellow-500',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
    ],
    'info' => [
        'bg' => 'bg-blue-50',
        'border' => 'border-blue-500',
        'text' => 'text-blue-800',
        'icon_bg' => 'bg-blue-100',
        'icon_color' => 'text-blue-500',
        'progress' => 'bg-blue-500',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    ],
];

$colors = $config[$type] ?? $config['info'];
@endphp

<div 
    x-data="{ 
        show: true,
        progress: 100,
        duration: {{ $duration }},
        init() {
            // Start progress bar animation
            const interval = 50; // Update every 50ms
            const steps = this.duration / interval;
            const decrement = 100 / steps;
            
            const timer = setInterval(() => {
                this.progress -= decrement;
                if (this.progress <= 0) {
                    clearInterval(timer);
                    this.show = false;
                }
            }, interval);
        }
    }"
    x-show="show"
    x-transition:enter="transform ease-out duration-300 transition"
    x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
    x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="pointer-events-auto w-full max-w-md overflow-hidden rounded-xl {{ $colors['bg'] }} shadow-2xl ring-1 ring-black ring-opacity-5 border-l-4 {{ $colors['border'] }}"
>
    <div class="p-5">
        <div class="flex items-start">
            <!-- Icon -->
            <div class="flex-shrink-0">
                <div class="h-12 w-12 rounded-full {{ $colors['icon_bg'] }} flex items-center justify-center">
                    <svg class="h-7 w-7 {{ $colors['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $colors['icon'] !!}
                    </svg>
                </div>
            </div>
            
            <!-- Message -->
            <div class="ml-4 w-0 flex-1 pt-1">
                <p class="text-base font-semibold {{ $colors['text'] }}">
                    {{ $message }}
                </p>
            </div>
            
            <!-- Close Button -->
            <div class="ml-4 flex flex-shrink-0">
                <button
                    type="button"
                    @click="show = false"
                    class="inline-flex rounded-md {{ $colors['text'] }} hover:{{ $colors['text'] }} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-{{ $type }}-50 focus:ring-{{ $type }}-500"
                >
                    <span class="sr-only">Sluiten</span>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Progress Bar -->
    <div class="h-1 bg-gray-200 bg-opacity-50">
        <div 
            class="h-full {{ $colors['progress'] }} transition-all ease-linear"
            :style="`width: ${progress}%`"
        ></div>
    </div>
</div>
