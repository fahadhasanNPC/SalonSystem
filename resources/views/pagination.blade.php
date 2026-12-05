@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="btn btn--ghost btn--sm" aria-disabled="true" style="opacity:.4">&larr; Previous</span>
        @else
            <a class="btn btn--ghost btn--sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">&larr; Previous</a>
        @endif

        <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="btn btn--ghost btn--sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Next &rarr;</a>
        @else
            <span class="btn btn--ghost btn--sm" aria-disabled="true" style="opacity:.4">Next &rarr;</span>
        @endif
    </nav>
@endif
