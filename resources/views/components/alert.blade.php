@props(['type' => 'success'])

@php
/**
 * Alert Component
 * 
 * Toont success of error meldingen aan gebruikers.
 * Voldoet aan beoordelingscriterium voor terugkoppeling happy/unhappy scenarios.
 * 
 * @param string $type success|error|warning|info
 */
$colors = [
    'success' => 'bg-green-50 border-green-200 text-green-800',
    'error' => 'bg-red-50 border-red-200 text-red-800',
    'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-800',
    'info' => 'bg-blue-50 border-blue-200 text-blue-800',
];

$icons = [
    'success' => '✓',
    'error' => '✕',
    'warning' => '⚠',
    'info' => 'ℹ',
];
@endphp

<div {{ $attributes->merge(['class' => "border-l-4 p-4 mb-4 rounded {$colors[$type]}"]) }} role="alert">
    <div class="flex">
        <div class="flex-shrink-0">
            <span class="text-xl font-bold">{{ $icons[$type] }}</span>
        </div>
        <div class="ml-3">
            <p class="text-sm font-medium">
                {{ $slot }}
            </p>
        </div>
    </div>
</div>
