@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'flush' => false,
])

<section {{ $attributes->merge(['class' => 'md-card']) }}>
    @if ($title !== null || isset($actions))
        <header class="md-card__header">
            <div class="md-card__heading">
                @if ($icon)
                    <span class="md-card__icon"><i class="{{ $icon }}"></i></span>
                @endif
                <div>
                    <h2 class="md-card__title">{{ $title }}</h2>
                    @if ($subtitle)
                        <p class="md-card__subtitle">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            @isset($actions)
                <div class="md-card__actions">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div class="md-card__body {{ $flush ? 'md-card__body--flush' : '' }}">
        {{ $slot }}
    </div>
</section>
