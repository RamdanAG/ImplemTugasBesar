<div class="nav-halaman">
    <div>
        @if ($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}">&laquo; Sebelumnya</a>
        @endif
    </div>
    <div>Halaman {{ $paginator->currentPage() }}</div>
    <div>
        @if ($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}">Berikutnya &raquo;</a>
        @endif
    </div>
</div>
