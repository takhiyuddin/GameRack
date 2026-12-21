@php
    $isPaginator = isset($paginator) && $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    $itemLabel = $label ?? 'item';
    $isEmbedded = ! empty($embedded);

    if ($isPaginator) {
        $total = $paginator->total();
        $from = $paginator->firstItem() ?? 0;
        $to = $paginator->lastItem() ?? 0;
        $prevUrl = $paginator->onFirstPage() ? null : $paginator->previousPageUrl();
        $nextUrl = $paginator->hasMorePages() ? $paginator->nextPageUrl() : null;
    } else {
        $total = (int) ($total ?? 0);
        $from = (int) ($from ?? 0);
        $to = (int) ($to ?? 0);
        $prevUrl = $prevUrl ?? null;
        $nextUrl = $nextUrl ?? null;
    }
@endphp

@if($total > 0)
    <nav class="mac-pagination {{ $isEmbedded ? 'mac-pagination-embedded' : '' }}" aria-label="Navigasi halaman">
        <span class="mac-pagination-summary">
            {{ number_format($from, 0, ',', '.') }} sampai {{ number_format($to, 0, ',', '.') }} dari {{ number_format($total, 0, ',', '.') }} {{ $itemLabel }}
        </span>

        <div class="mac-pagination-controls">
            @if($prevUrl)
                <a href="{{ $prevUrl }}" class="mac-pagination-link" rel="prev">
                    <svg class="mac-pagination-chevron" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M10 3.5L5.5 8L10 12.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Sebelumnya</span>
                </a>
            @else
                <span class="mac-pagination-link is-disabled" aria-disabled="true">
                    <svg class="mac-pagination-chevron" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M10 3.5L5.5 8L10 12.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Sebelumnya</span>
                </span>
            @endif

            @if($nextUrl)
                <a href="{{ $nextUrl }}" class="mac-pagination-link" rel="next">
                    <span>Berikutnya</span>
                    <svg class="mac-pagination-chevron" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M6 3.5L10.5 8L6 12.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            @else
                <span class="mac-pagination-link is-disabled" aria-disabled="true">
                    <span>Berikutnya</span>
                    <svg class="mac-pagination-chevron" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M6 3.5L10.5 8L6 12.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
