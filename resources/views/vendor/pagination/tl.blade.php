@if ($paginator->hasPages())
    <nav class="tl-pagination" aria-label="Pagination Navigation">
        <div class="tl-pagination-inner">

            {{-- Previous Page --}}
            @if ($paginator->onFirstPage())
                <span class="tl-page-arrow disabled" aria-disabled="true">
                    <i class="bi bi-chevron-left"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="tl-page-arrow"
                   aria-label="Previous page">
                    <i class="bi bi-chevron-left"></i>
                </a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($elements as $element)

                @if (is_string($element))
                    <span class="tl-page-dots">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())
                            <span class="tl-page-number active"
                                  aria-current="page">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="tl-page-number"
                               aria-label="Go to page {{ $page }}">
                                {{ $page }}
                            </a>
                        @endif

                    @endforeach
                @endif

            @endforeach

            {{-- Next Page --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="tl-page-arrow"
                   aria-label="Next page">
                    <i class="bi bi-chevron-right"></i>
                </a>
            @else
                <span class="tl-page-arrow disabled" aria-disabled="true">
                    <i class="bi bi-chevron-right"></i>
                </span>
            @endif

        </div>
    </nav>
@endif

<style>
    .tl-pagination {
        display: flex;
        justify-content: center;
        width: 100%;
        margin: 28px 0 12px;
    }

    .tl-pagination .tl-pagination-inner {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tl-pagination .tl-page-number,
    .tl-pagination .tl-page-arrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 38px;
        padding: 0 10px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #ffffff;
        color: #334155;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color .2s ease,
                    border-color .2s ease,
                    color .2s ease;
    }

    .tl-pagination .tl-page-number:hover,
    .tl-pagination .tl-page-arrow:not(.disabled):hover {
        background: #eff6ff;
        border-color: #3376f2;
        color: #2563eb;
    }

    .tl-pagination .tl-page-number.active {
        background: #3376f2;
        border-color: #3376f2;
        color: #ffffff;
        cursor: default;
    }

    .tl-pagination .tl-page-arrow.disabled {
        background: #f8fafc;
        color: #cbd5e1;
        cursor: not-allowed;
        pointer-events: none;
    }

    .tl-pagination .tl-page-dots {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        color: #64748b;
        font-size: 14px;
    }

    @media (max-width: 480px) {
        .tl-pagination .tl-pagination-inner {
            gap: 5px;
        }

        .tl-pagination .tl-page-number,
        .tl-pagination .tl-page-arrow {
            min-width: 34px;
            height: 36px;
            padding: 0 8px;
            border-radius: 7px;
        }
    }
</style>
