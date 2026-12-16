@props(['route', 'weekStart', 'weekEnd', 'params' => []])

<div class="week-nav">
    <a href="{{ route($route, [...$params, 'week' => $weekStart->copy()->subWeek()->toDateString()]) }}" class="btn btn-soft btn-icon btn-sm" aria-label="Minggu sebelumnya" data-bs-toggle="tooltip" title="Minggu sebelumnya">
        <i class="bi bi-chevron-left"></i>
    </a>
    <span class="label">
        <i class="bi bi-calendar-range text-primary me-1"></i>
        {{ $weekStart->translatedFormat('d M') }} – {{ $weekEnd->translatedFormat('d M Y') }}
    </span>
    <a href="{{ route($route, [...$params, 'week' => $weekStart->copy()->addWeek()->toDateString()]) }}" class="btn btn-soft btn-icon btn-sm" aria-label="Minggu berikutnya" data-bs-toggle="tooltip" title="Minggu berikutnya">
        <i class="bi bi-chevron-right"></i>
    </a>
    @unless ($weekStart->isSameDay(now()->startOfWeek()))
        <a href="{{ route($route, $params) }}" class="btn btn-primary btn-sm px-3">Minggu ini</a>
    @endunless
</div>
