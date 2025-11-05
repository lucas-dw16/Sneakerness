@props([
    'name' => 'form-modal',
    'title' => 'Formulier',
    'action' => '',
    'method' => 'POST',
    'submitText' => 'Opslaan',
    'cancelText' => 'Annuleren',
    'size' => '2xl'
])

@php
/**
 * Form Modal Component
 * 
 * Herbruikbare modal met formulier voor create/edit acties
 * 
 * Props:
 * - name: Unieke modal identifier
 * - title: Modal titel
 * - action: Form action URL
 * - method: HTTP method (POST, PUT, PATCH, DELETE)
 * - submitText: Tekst voor submit button
 * - cancelText: Tekst voor cancel button
 * - size: Modal grootte (md, lg, xl, 2xl, 3xl, 4xl)
 * 
 * Usage:
 * <x-form-modal 
 *     name="create-event" 
 *     title="Nieuw Evenement"
 *     action="{{ route('evenements.store') }}"
 *     method="POST"
 *     size="3xl"
 * >
 *     <x-slot name="content">
 *         <!-- Form fields -->
 *     </x-slot>
 * </x-form-modal>
 * 
 * Open: @click="$dispatch('open-modal', 'create-event')"
 */
@endphp

<x-modal :name="$name" :max-width="$size">
    <!-- Header -->
    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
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

    <!-- Form -->
    <form action="{{ $action }}" method="POST" {{ $attributes->except(['name', 'title', 'action', 'method', 'submitText', 'cancelText', 'size']) }}>
        @csrf
        @if(in_array(strtoupper($method), ['PUT', 'PATCH', 'DELETE']))
            @method($method)
        @endif

        <!-- Content -->
        <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
            {{ $content ?? $slot }}
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row gap-3 border-t border-gray-200">
            <button
                type="button"
                @click="$dispatch('close-modal', '{{ $name }}')"
                class="flex-1 sm:flex-none inline-flex justify-center items-center px-6 py-3 bg-white border-2 border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                {{ $cancelText }}
            </button>
            <button
                type="submit"
                class="flex-1 sm:flex-none inline-flex justify-center items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 border border-transparent rounded-lg font-medium text-white hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition shadow-lg"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ $submitText }}
            </button>
        </div>
    </form>
</x-modal>
