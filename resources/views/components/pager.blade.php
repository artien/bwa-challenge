@props(['paginator'])
@if ($paginator->hasPages())
    <nav aria-label="Halaman" class="mt-5 flex items-center justify-between gap-4">
        @if ($paginator->onFirstPage())
            <span></span>
        @else
            <a class="btn btn-quiet" rel="prev" href="{{ $paginator->previousPageUrl() }}">{{ __('pagination.previous') }}</a>
        @endif
        <span class="text-soft">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="btn btn-quiet" rel="next" href="{{ $paginator->nextPageUrl() }}">{{ __('pagination.next') }}</a>
        @else
            <span></span>
        @endif
    </nav>
@endif
