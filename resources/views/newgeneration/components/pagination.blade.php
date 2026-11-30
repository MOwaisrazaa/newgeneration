@if ($paginator->hasPages())
    <div class="pagination-container" style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 30px; flex-wrap: wrap;">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="page-btn prev-next disabled" style="opacity: 0.5; cursor: not-allowed; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-chevron-left" style="font-size: 14px; width: 14px; height: 14px; display: inline-block;"></i> Previous
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="page-btn prev-next" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-chevron-left" style="font-size: 14px; width: 14px; height: 14px; display: inline-block;"></i> Previous
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="page-dots" style="color: var(--text-muted); padding: 0 4px;">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <button class="page-btn active" type="button">{{ $page }}</button>
                    @else
                        <a href="{{ $url }}" class="page-btn" style="text-decoration: none;">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="page-btn prev-next" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                Next <i class="fas fa-chevron-right" style="font-size: 14px; width: 14px; height: 14px; display: inline-block;"></i>
            </a>
        @else
            <span class="page-btn prev-next disabled" style="opacity: 0.5; cursor: not-allowed; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                Next <i class="fas fa-chevron-right" style="font-size: 14px; width: 14px; height: 14px; display: inline-block;"></i>
            </span>
        @endif
    </div>
@endif
