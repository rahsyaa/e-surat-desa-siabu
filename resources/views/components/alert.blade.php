@props(['type' => 'info', 'message'])

@php
    $classes = [
        'success' => 'bg-green-50 border-green-200 text-green-600',
        'error' => 'bg-red-50 border-red-200 text-red-600',
        'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-600',
        'info' => 'bg-blue-50 border-blue-200 text-blue-600',
    ];
    
    $icons = [
        'success' => 'fa-check-circle',
        'error' => 'fa-exclamation-circle',
        'warning' => 'fa-exclamation-triangle',
        'info' => 'fa-info-circle',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'border px-4 py-3 rounded ' . ($classes[$type] ?? $classes['info'])]) }}>
    <i class="fas {{ $icons[$type] ?? $icons['info'] }} mr-2"></i>
    {{ $message ?? $slot }}
</div>