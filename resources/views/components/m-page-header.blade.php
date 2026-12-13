@props([
    'title',
    'subtitle' => null,
])

<div class="md-page-header">
    <div class="md-page-header__text">
        <h1 class="md-page-header__title">{{ $title }}</h1>
        @if ($subtitle)
            <p class="md-page-header__subtitle">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="md-page-header__actions">{{ $actions }}</div>
    @endisset
</div>
