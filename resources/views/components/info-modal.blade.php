@props([
    'name' => 'info-modal',
    'title' => 'Informatie',
    'size' => 'md'
])

@php
/**
 * Info Modal Component
 * 
 * Herbruikbare modal voor informatie weergave (read-only)
 * 
 * Props:
 * - name: Unieke modal identifier
 * - title: Modal titel
 * - size: Modal grootte (sm, md, lg, xl, 2xl)
 * 
 * Usage:
 * <x-info-modal name="user-details" title="Gebruiker Details" size="lg">
 *     <x-slot name="content">
 *         <dl class="space-y-3">
 *             <div>
 *                 <dt class="font-semibold">Naam:</dt>
 *                 <dd>John Doe</dd>
 *             </div>
 *         </dl>
 *     </x-slot>
 * </x-info-modal>
 * 
 * Open: @click="$dispatch('open-modal', 'user-details')"
 */
@endphp

<x-modal :name="$name" :max-width="$size">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
        <div class="flex items-center justify-between">
            <h3 class="text-xl font-bold text-white">{{ $title }}</h3>
            <button
                type="button"
                @click="$dispatch('close-modal', '{{ $name }}')"
                class="text-white hover:text-gray-200 transition"
            >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Content -->
    <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
        {{ $content ?? $slot }}
    </div>

    <!-- Footer -->
    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-200">
        <button
            type="button"
            @click="$dispatch('close-modal', '{{ $name }}')"
            class="inline-flex justify-center items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition"
        >
            Sluiten
        </button>
    </div>
</x-modal>
