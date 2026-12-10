@props(['type' => 'info'])

@php
    $icons = [
        'success' => 'M5 13l4 4L19 7',
        'error' => 'M6 18L18 6M6 6l12 12',
        'warning' => 'M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z',
        'info' => 'M12 11v5m0-8h.01',
    ];
    $path = $icons[$type] ?? $icons['info'];
@endphp

<div {{ $attributes->merge(['class' => 'alert alert--'.$type]) }}
     role="{{ $type === 'error' ? 'alert' : 'status' }}">
    <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
        @if ($type === 'info')
            <circle cx="12" cy="12" r="9"/>
        @endif
        <path d="{{ $path }}"/>
    </svg>
    <div>{{ $slot }}</div>
</div>
