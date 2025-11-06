@extends('layouts.app')

@section('title', 'Toast & Dialog Demo')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Toast Demo -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-pink-600 p-6">
            <h2 class="text-2xl font-bold text-white">🎨 Toast Notifications</h2>
            <p class="text-purple-100 mt-1">Test alle toast notification types</p>
        </div>

        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Success Toast -->
                <form method="POST" action="{{ route('demo.toast') }}">
                    @csrf
                    <input type="hidden" name="type" value="success">
                    <input type="hidden" name="message" value="Stand succesvol gereserveerd! Je ontvangt een bevestigingsmail.">
                    <button type="submit" class="w-full px-6 py-4 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg shadow-lg transition transform hover:-translate-y-0.5">
                        <div class="flex items-center justify-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Success Toast
                        </div>
                    </button>
                </form>

                <!-- Error Toast -->
                <form method="POST" action="{{ route('demo.toast') }}">
                    @csrf
                    <input type="hidden" name="type" value="error">
                    <input type="hidden" name="message" value="Er ging iets mis! Probeer het later opnieuw.">
                    <button type="submit" class="w-full px-6 py-4 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-lg shadow-lg transition transform hover:-translate-y-0.5">
                        <div class="flex items-center justify-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Error Toast
                        </div>
                    </button>
                </form>

                <!-- Warning Toast -->
                <form method="POST" action="{{ route('demo.toast') }}">
                    @csrf
                    <input type="hidden" name="type" value="warning">
                    <input type="hidden" name="message" value="Let op! Je hebt slechts 5 minuten om de betaling te voltooien.">
                    <button type="submit" class="w-full px-6 py-4 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg shadow-lg transition transform hover:-translate-y-0.5">
                        <div class="flex items-center justify-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            Warning Toast
                        </div>
                    </button>
                </form>

                <!-- Info Toast -->
                <form method="POST" action="{{ route('demo.toast') }}">
                    @csrf
                    <input type="hidden" name="type" value="info">
                    <input type="hidden" name="message" value="Nieuwe evenementen zijn beschikbaar! Bekijk ze nu.">
                    <button type="submit" class="w-full px-6 py-4 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg shadow-lg transition transform hover:-translate-y-0.5">
                        <div class="flex items-center justify-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Info Toast
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Confirm Dialog Demo -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 p-6">
            <h2 class="text-2xl font-bold text-white">💬 Confirm Dialogs</h2>
            <p class="text-orange-100 mt-1">Test custom bevestigingsdialogen</p>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Warning Confirm -->
                <button 
                    type="button"
                    @click="$dispatch('open-confirm', 'demo-warning')"
                    class="w-full px-6 py-4 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-lg shadow-lg transition transform hover:-translate-y-0.5"
                >
                    <div class="flex items-center justify-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Warning Dialog
                    </div>
                </button>

                <!-- Danger Confirm -->
                <button 
                    type="button"
                    @click="$dispatch('open-confirm', 'demo-danger')"
                    class="w-full px-6 py-4 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-lg shadow-lg transition transform hover:-translate-y-0.5"
                >
                    <div class="flex items-center justify-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Danger Dialog
                    </div>
                </button>

                <!-- Info Confirm -->
                <button 
                    type="button"
                    @click="$dispatch('open-confirm', 'demo-info')"
                    class="w-full px-6 py-4 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg shadow-lg transition transform hover:-translate-y-0.5"
                >
                    <div class="flex items-center justify-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Info Dialog
                    </div>
                </button>

                <!-- Question Confirm -->
                <button 
                    type="button"
                    @click="$dispatch('open-confirm', 'demo-question')"
                    class="w-full px-6 py-4 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg shadow-lg transition transform hover:-translate-y-0.5"
                >
                    <div class="flex items-center justify-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Question Dialog
                    </div>
                </button>
            </div>
        </div>
    </div>

    <!-- Features List -->
    <div class="bg-gray-50 rounded-lg p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">✨ Features</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <h4 class="font-semibold text-gray-800 mb-2">🎨 Toast Notifications:</h4>
                <ul class="space-y-2 text-gray-700 text-sm">
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Auto-dismiss na 5 seconden</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Animated progress bar</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Midden boven gecentreerd</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Grotere formaat voor betere leesbaarheid</span>
                    </li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800 mb-2">💬 Confirm Dialogs:</h4>
                <ul class="space-y-2 text-gray-700 text-sm">
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Custom styling per type</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Backdrop blur effect</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Escape key om te sluiten</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Smooth animations</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Dialog Instances -->
<x-confirm-dialog 
    trigger="demo-warning"
    title="Reservering Annuleren"
    message="Weet je zeker dat je deze reservering wilt annuleren? De stand wordt weer beschikbaar."
    confirmText="Ja, Annuleren"
    cancelText="Nee, Behouden"
    confirmColor="orange"
    icon="warning"
/>

<x-confirm-dialog 
    trigger="demo-danger"
    title="Account Verwijderen"
    message="Deze actie kan niet ongedaan worden gemaakt. Al je data wordt permanent verwijderd."
    confirmText="Ja, Verwijderen"
    cancelText="Annuleren"
    confirmColor="red"
    icon="danger"
/>

<x-confirm-dialog 
    trigger="demo-info"
    title="Nieuwe Functie Beschikbaar"
    message="We hebben een nieuwe functie toegevoegd die je workflow kan verbeteren. Wil je meer informatie?"
    confirmText="Ja, Toon Info"
    cancelText="Niet Nu"
    confirmColor="blue"
    icon="info"
/>

<x-confirm-dialog 
    trigger="demo-question"
    title="Betaling Voltooien"
    message="Je hebt nog een openstaande betaling. Wil je deze nu voltooien?"
    confirmText="Ja, Betalen"
    cancelText="Later"
    confirmColor="green"
    icon="question"
/>
@endsection
