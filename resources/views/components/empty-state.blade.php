@props(['icon' => 'inbox', 'title', 'text' => null])

<div {{ $attributes->class('empty-state') }}>
    <div class="icon"><i class="bi bi-{{ $icon }}"></i></div>
    <h5 class="fw-bold mb-1">{{ $title }}</h5>
    @if ($text)
        <p class="text-muted mx-auto mb-3" style="max-width: 420px">{{ $text }}</p>
    @endif
    {{ $slot }}
</div>
