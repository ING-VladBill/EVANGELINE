@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" style="display: flex; justify-content: space-between; align-items: center; padding: 2rem 0; font-family: 'Inter', sans-serif;">
        {{-- Showing text --}}
        <div style="color: #666; font-size: 0.9rem;">
            Showing <strong>{{ $paginator->firstItem() }}</strong> to <strong>{{ $paginator->lastItem() }}</strong> of <strong>{{ $paginator->total() }}</strong> results
        </div>
        
        {{-- Pagination Links --}}
        <div style="display: flex; gap: 0.5rem; align-items: center;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span style="padding: 0.5rem 1rem; border: 1px solid #E0E0E4; background: #f5f5f5; color: #999; cursor: not-allowed; border-radius: 4px;">
                    &laquo; Prev
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" style="padding: 0.5rem 1rem; border: 1px solid #E0E0E4; background: white; color: #1C1B1F; text-decoration: none; border-radius: 4px; transition: all 0.3s ease;">
                    &laquo; Prev
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span style="padding: 0.5rem 1rem; color: #999;">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span style="padding: 0.5rem 1rem; border: 1px solid #1C1B1F; background: #1C1B1F; color: white; font-weight: 600; border-radius: 4px; min-width: 40px; text-align: center;">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" style="padding: 0.5rem 1rem; border: 1px solid #E0E0E4; background: white; color: #1C1B1F; text-decoration: none; border-radius: 4px; min-width: 40px; text-align: center; transition: all 0.3s ease;">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" style="padding: 0.5rem 1rem; border: 1px solid #E0E0E4; background: white; color: #1C1B1F; text-decoration: none; border-radius: 4px; transition: all 0.3s ease;">
                    Next &raquo;
                </a>
            @else
                <span style="padding: 0.5rem 1rem; border: 1px solid #E0E0E4; background: #f5f5f5; color: #999; cursor: not-allowed; border-radius: 4px;">
                    Next &raquo;
                </span>
            @endif
        </div>
    </nav>

    <style>
        nav[aria-label="Pagination Navigation"] a:hover {
            background: #F5F4EF !important;
            border-color: #1C1B1F !important;
            transform: translateY(-2px);
        }
    </style>
@endif
