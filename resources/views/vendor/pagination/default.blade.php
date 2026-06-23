@if ($paginator->hasPages())
    <nav style="margin-top:12px;display:flex;gap:4px;align-items:center;font-size:0.85rem;">

        @if ($paginator->onFirstPage())
            <span style="padding:4px 10px;border:1px solid #ddd;border-radius:3px;color:#aaa;">← Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
                style="padding:4px 10px;border:1px solid #ccc;border-radius:3px;text-decoration:none;color:#333;">←
                Prev</a>
        @endif


        <span style="padding:4px 8px;color:#666;">
            Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
        </span>


        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
                style="padding:4px 10px;border:1px solid #ccc;border-radius:3px;text-decoration:none;color:#333;">Next
                →</a>
        @else
            <span style="padding:4px 10px;border:1px solid #ddd;border-radius:3px;color:#aaa;">Next →</span>
        @endif
    </nav>
@endif
