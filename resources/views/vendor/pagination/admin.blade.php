<nav class="admin-pagination" aria-label="Pagination de la liste">
    <p class="admin-pagination__summary">Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</p>
    <ul class="admin-pagination__links">
        @if ($paginator->previousPageUrl())
            <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Précédente</a></li>
        @else
            <li><span aria-disabled="true">‹ Précédente</span></li>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <li><span aria-hidden="true">{{ $element }}</span></li>
            @else
                @foreach ($element as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <li><span aria-current="page" aria-label="Page {{ $page }}">{{ $page }}</span></li>
                    @else
                        <li><a href="{{ $url }}" aria-label="Page {{ $page }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->nextPageUrl())
            <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">Suivante ›</a></li>
        @else
            <li><span aria-disabled="true">Suivante ›</span></li>
        @endif
    </ul>
</nav>
