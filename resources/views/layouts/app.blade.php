<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body>
@php
    $authUser = auth()->user();
    $monthSpent = (int) $authUser->expenses()
        ->whereBetween('spent_at', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
        ->sum('amount');
    $budgetPct = $authUser->monthly_budget ? min(100, round($monthSpent / $authUser->monthly_budget * 100)) : null;

    $menu = [
        'Menu Utama' => [
            ['route' => 'dashboard', 'match' => 'dashboard', 'icon' => 'grid-1x2', 'active_icon' => 'grid-1x2-fill', 'label' => 'Dashboard'],
            ['route' => 'recipes.index', 'match' => 'recipes.*', 'icon' => 'journal-bookmark', 'active_icon' => 'journal-bookmark-fill', 'label' => 'Menu & Resep'],
            ['route' => 'meal-plans.index', 'match' => 'meal-plans.*', 'icon' => 'calendar-week', 'active_icon' => 'calendar-week-fill', 'label' => 'Meal Planner'],
            ['route' => 'pantry.index', 'match' => 'pantry.*', 'icon' => 'basket2', 'active_icon' => 'basket2-fill', 'label' => 'My Pantry'],
            ['route' => 'shopping.index', 'match' => 'shopping.*', 'icon' => 'cart3', 'active_icon' => 'cart-fill', 'label' => 'Daftar Belanja'],
            ['route' => 'expenses.index', 'match' => 'expenses.*', 'icon' => 'wallet2', 'active_icon' => 'wallet-fill', 'label' => 'Pengeluaran'],
            ['route' => 'reports.index', 'match' => 'reports.*', 'icon' => 'file-earmark-pdf', 'active_icon' => 'file-earmark-pdf-fill', 'label' => 'Laporan PDF'],
        ],
    ];

    if ($authUser->isAdmin()) {
        $menu['Administrator'] = [
            ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'icon' => 'people', 'active_icon' => 'people-fill', 'label' => 'Kelola Pengguna'],
            ['route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'icon' => 'tags', 'active_icon' => 'tags-fill', 'label' => 'Kategori Menu'],
            ['route' => 'admin.reports.index', 'match' => 'admin.reports.*', 'icon' => 'clipboard-data', 'active_icon' => 'clipboard-data-fill', 'label' => 'Laporan Admin'],
        ];
    }
@endphp

<aside class="app-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Navigasi utama">
    <div class="offcanvas-body">
        <div class="d-flex align-items-center justify-content-between px-2">
            <a href="{{ route('dashboard') }}" class="brand">
                <span class="brand-logo"><i class="bi bi-egg-fried"></i></span>
                <span>
                    <span class="brand-name d-block">Meal<span>Mate</span></span>
                    <span class="brand-tag">Food &amp; Meal Planner</span>
                </span>
            </a>
            <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
        </div>

        @foreach ($menu as $group => $items)
            <div class="side-label small-caps">{{ $group }}</div>
            <nav class="nav flex-column side-nav">
                @foreach ($items as $item)
                    <a href="{{ route($item['route']) }}" @class(['nav-link', 'active' => request()->routeIs($item['match'])])>
                        <i class="bi bi-{{ request()->routeIs($item['match']) ? $item['active_icon'] : $item['icon'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        @endforeach

        <div class="side-card mt-4">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-piggy-bank fs-5"></i>
                <span class="fw-semibold small">Pengeluaran {{ now()->translatedFormat('F') }}</span>
            </div>
            <div class="fs-5 fw-bold">{{ rupiah($monthSpent) }}</div>
            @if ($budgetPct !== null)
                <div class="progress my-2" role="progressbar" aria-valuenow="{{ $budgetPct }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{ $budgetPct }}%"></div>
                </div>
                <div class="small opacity-75">{{ $budgetPct }}% dari budget {{ rupiah($authUser->monthly_budget) }}</div>
            @else
                <a href="{{ route('profile.edit') }}" class="small text-white opacity-75">Atur budget bulanan &rarr;</a>
            @endif
        </div>
    </div>
</aside>

<div class="app-main">
    <header class="app-topbar">
        <div class="app-container d-flex align-items-center gap-3">
            <button class="btn btn-soft btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="min-w-0">
                <div class="small-caps d-none d-sm-block">@yield('eyebrow', 'MealMate')</div>
                <div class="fw-bold text-truncate">@yield('title')</div>
            </div>
            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="date-pill d-none d-md-inline-flex align-items-center gap-2">
                    <i class="bi bi-calendar3 text-primary"></i>{{ now()->translatedFormat('l, d F Y') }}
                </span>
                <div class="dropdown">
                    <button class="btn p-0 border-0 d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                        <span @class(['avatar', 'is-admin' => $authUser->isAdmin()])>{{ $authUser->initials() }}</span>
                        <span class="d-none d-sm-block text-start lh-sm">
                            <span class="d-block fw-semibold small">{{ \Illuminate\Support\Str::limit($authUser->name, 18) }}</span>
                            <span class="d-block text-muted" style="font-size:.72rem">{{ \App\Models\User::ROLES[$authUser->role] ?? $authUser->role }}</span>
                        </span>
                        <i class="bi bi-chevron-down small text-muted d-none d-sm-block"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2">
                            <div class="fw-semibold">{{ $authUser->name }}</div>
                            <div class="small text-muted">{{ $authUser->email }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear"></i> Profil &amp; Budget</a></li>
                        <li><a class="dropdown-item" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-pdf"></i> Laporan PDF</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <main class="app-content">
        <div class="app-container">
            @yield('content')
        </div>
    </main>

    <footer class="app-footer">
        <div class="app-container d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} MealMate &middot; Final Project PBKK</span>
            <span>Dibuat dengan Laravel {{ app()->version() }}</span>
        </div>
    </footer>
</div>

{{-- Modal konfirmasi global untuk form[data-confirm] --}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mx-auto mb-3 d-grid rounded-4" style="width:60px;height:60px;place-items:center;background:var(--mm-rose-soft)">
                    <i class="bi bi-trash3 fs-3 text-danger"></i>
                </div>
                <h5 class="fw-bold mb-1">Yakin?</h5>
                <p class="text-muted small mb-4" data-confirm-text>Data akan dihapus permanen.</p>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-soft flex-fill" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger flex-fill" data-confirm-yes>Ya, lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.partials.flash')
@include('layouts.partials.scripts')
</body>
</html>
