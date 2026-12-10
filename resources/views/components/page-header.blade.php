@props(['title', 'eyebrow' => null, 'description' => null])

<div class="page-head">
    <div class="page-head__row">
        <div>
            @if ($eyebrow)
                <p class="eyebrow">{{ $eyebrow }}</p>
            @endif
            <h1 class="page-title">{{ $title }}</h1>
            @if ($description)
                <p class="page-desc">{{ $description }}</p>
            @endif
        </div>

        @isset($actions)
            <div class="page-actions">{{ $actions }}</div>
        @endisset
    </div>

    @if (! $slot->isEmpty())
        {{ $slot }}
    @endif
</div>
