@if ($paginator->hasPages())
    <nav class="pager" role="navigation" aria-label="Navigasi halaman">
        <div class="pager__items">
            @if ($paginator->onFirstPage())
                <span class="pager__link is-disabled" aria-disabled="true">‹ Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="pager__link" rel="prev">‹ Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="pager__link is-disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pager__link is-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="pager__link">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="pager__link" rel="next">Berikutnya ›</a>
            @else
                <span class="pager__link is-disabled" aria-disabled="true">Berikutnya ›</span>
            @endif
        </div>

        <p class="pager__info">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>
    </nav>
@endif
