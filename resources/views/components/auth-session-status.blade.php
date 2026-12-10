@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert--success']) }}>
        <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M5 13l4 4L19 7"/>
        </svg>
        <div>{{ $status }}</div>
    </div>
@endif
