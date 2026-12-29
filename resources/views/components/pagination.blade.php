@if ($paginator->hasPages())
    <div class="pagination-bar">
        <div class="small muted">
            Showing <strong style="color:var(--text-primary);">{{ $paginator->firstItem() }}</strong>
            to <strong style="color:var(--text-primary);">{{ $paginator->lastItem() }}</strong>
            of <strong style="color:var(--text-primary);">{{ $paginator->total() }}</strong> records
        </div>

        <nav class="pagination-links" aria-label="Pagination">
            @if ($paginator->onFirstPage())
                <span class="page-pill disabled">&laquo;</span>
            @else
                <a class="page-pill" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo;</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="page-pill disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-pill active">{{ $page }}</span>
                        @else
                            <a class="page-pill" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="page-pill" href="{{ $paginator->nextPageUrl() }}" rel="next">&raquo;</a>
            @else
                <span class="page-pill disabled">&raquo;</span>
            @endif
        </nav>
    </div>
@endif
