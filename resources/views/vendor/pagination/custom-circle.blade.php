@if ($paginator->hasPages())
    <ul class="pagination d-flex justify-content-center">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <li class="page-item disabled me-2">
                <span class="page-link rounded-circle">&laquo;</span>
            </li>
        @else
            <li class="page-item me-2">
                <a class="page-link rounded-circle" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo;</a>
            </li>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <li class="page-item disabled me-2"><span class="page-link rounded-circle">{{ $element }}</span></li>
            @endif

            {{-- Page Number Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="page-item active me-2">
                            <span class="page-link rounded-circle bg-dark text-white border-dark">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item me-2">
                            <a class="page-link rounded-circle text-dark bg-light" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <li class="page-item ms-2">
                <a class="page-link rounded-circle" href="{{ $paginator->nextPageUrl() }}" rel="next">&raquo;</a>
            </li>
        @else
            <li class="page-item disabled ms-2">
                <span class="page-link rounded-circle">&raquo;</span>
            </li>
        @endif
    </ul>
@endif
