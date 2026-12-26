@if ($paginator->hasPages())
    <nav class="jr-pager" role="navigation" aria-label="Pagination">
        <span class="jr-pager__info">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} / {{ $paginator->total() }}
        </span>

        <div class="jr-pager__list">
            @if ($paginator->onFirstPage())
                <span class="jr-pager__item is-disabled" aria-disabled="true" aria-label="Previous">
                    @svg('tabler-chevron-left', '', ['width' => 15, 'height' => 15, 'aria-hidden' => 'true'])
                </span>
            @else
                <a class="jr-pager__item" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous">
                    @svg('tabler-chevron-left', '', ['width' => 15, 'height' => 15, 'aria-hidden' => 'true'])
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="jr-pager__dots" aria-disabled="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="jr-pager__item is-active" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="jr-pager__item" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="jr-pager__item" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next">
                    @svg('tabler-chevron-right', '', ['width' => 15, 'height' => 15, 'aria-hidden' => 'true'])
                </a>
            @else
                <span class="jr-pager__item is-disabled" aria-disabled="true" aria-label="Next">
                    @svg('tabler-chevron-right', '', ['width' => 15, 'height' => 15, 'aria-hidden' => 'true'])
                </span>
            @endif
        </div>
    </nav>
@endif
