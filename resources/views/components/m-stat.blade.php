@props([
    'label',
    'value',
    'icon' => 'fas fa-chart-line',
    'tone' => 'primary',
    'hint' => null,
    'trend' => null,
    'href' => null,
])

@php
    $tone = in_array($tone, ['primary', 'success', 'warning', 'danger', 'info', 'neutral'], true) ? $tone : 'primary';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'md-stat md-stat--'.$tone]) }}>
@else
    <div {{ $attributes->merge(['class' => 'md-stat md-stat--'.$tone]) }}>
@endif

    <span class="md-stat__icon"><i class="{{ $icon }}"></i></span>
    <span class="md-stat__body">
        <span class="md-stat__label">{{ $label }}</span>
        <span class="md-stat__value">{{ $value }}</span>
        @if ($hint !== null || $trend !== null)
            <span class="md-stat__foot">
                @if ($trend !== null)
                    <span class="md-chip {{ $trend >= 0 ? 'md-chip--up' : 'md-chip--down' }}">
                        <i class="fas fa-arrow-{{ $trend >= 0 ? 'up' : 'down' }}"></i>
                        {{ number_format(abs($trend), 1, ',', '.') }}%
                    </span>
                @endif
                @if ($hint !== null)
                    <span class="md-stat__hint">{{ $hint }}</span>
                @endif
            </span>
        @endif
    </span>

@if ($href)
    </a>
@else
    </div>
@endif
