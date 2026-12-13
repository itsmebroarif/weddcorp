@props([
    'icon' => 'far fa-folder-open',
    'text' => 'Belum ada data.',
])

<div class="md-empty">
    <i class="{{ $icon }}"></i>
    {{ $text }}
</div>
