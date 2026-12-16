@props(['icon', 'label', 'value', 'hint' => null, 'tone' => 'green'])

<div {{ $attributes->class(['card stat-card', 'tone-'.$tone]) }}>
    <div class="card-body">
        <div class="stat-icon"><i class="bi bi-{{ $icon }}"></i></div>
        <div class="min-w-0">
            <div class="stat-label">{{ $label }}</div>
            <div class="stat-value text-truncate">{{ $value }}</div>
            @if ($hint)
                <div class="stat-hint">{{ $hint }}</div>
            @endif
            {{ $slot }}
        </div>
    </div>
</div>
