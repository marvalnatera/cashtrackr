@props(['type' => 'success', 'message' => ''])


@php
    
    // define los colores para cada tipo de alerta
    $colors = [
        'success' => 'border-green-400 bg-green-100 text-green-700',
        'error' => 'border-red-400 bg-red-100 text-red-700',
        'warning' => 'border-yellow-400 bg-yellow-100 text-yellow-700',
        'info' => 'border-blue-400 bg-blue-100 text-blue-700',
    ];

    // obtiene la clase de color correspondiente al tipo de alerta
    $colorClass = $colors[$type] ?? $colors['success'];

@endphp

@if ($message)

    <p class="my-10 text-center border-l-8 font-bold py-3 uppercase text-sm {{ $colorClass }}">
        {{ $message }}
    </p>

@endif