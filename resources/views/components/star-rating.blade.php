@props([
    'rating' => 0,
    'max' => 5,
    'size' => 'md',
    'showValue' => true,
    'decimals' => 1,
])

@php
    $value = max(0, min($max, (float) $rating));
    $px = match ($size) {
        'sm' => 14,
        'lg' => 19,
        default => 16,
    };
    $starPath = 'M12 2.25c.46 0 .88.26 1.08.67l2.36 4.78 5.28.77c.46.07.84.39.98.83.14.44.02.92-.31 1.24l-3.82 3.72.9 5.26c.08.46-.11.92-.48 1.19-.38.27-.88.31-1.29.09L12 18.32l-4.7 2.48c-.41.22-.91.18-1.29-.09-.37-.27-.56-.73-.48-1.19l.9-5.26-3.82-3.72a1.2 1.2 0 0 1-.31-1.24c.14-.44.52-.76.98-.83l5.28-.77 2.36-4.78c.2-.41.62-.67 1.08-.67Z';
@endphp

<span {{ $attributes->merge(['class' => "mac-stars mac-stars-{$size}"]) }} aria-label="Rating {{ number_format($value, $decimals) }} dari {{ $max }}">
    <span class="mac-stars-track" aria-hidden="true">
        @for($i = 1; $i <= $max; $i++)
            @php
                $fill = max(0, min(1, $value - ($i - 1)));
                $percent = round($fill * 100, 1);
            @endphp
            <span class="mac-star-slot" style="width:{{ $px }}px; height:{{ $px }}px;">
                <svg class="mac-star-base" viewBox="0 0 24 24" width="{{ $px }}" height="{{ $px }}">
                    <path d="{{ $starPath }}" />
                </svg>
                @if($percent > 0)
                    <span class="mac-star-fill" style="width:{{ $percent }}%;">
                        <svg viewBox="0 0 24 24" width="{{ $px }}" height="{{ $px }}">
                            <path d="{{ $starPath }}" />
                        </svg>
                    </span>
                @endif
            </span>
        @endfor
    </span>
    @if($showValue)
        <span class="mac-star-value">{{ number_format($value, $decimals) }}</span>
    @endif
</span>
