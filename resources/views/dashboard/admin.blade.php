@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('eyebrow', 'Administrator')

@section('content')
    <x-page-header title="Halo, {{ explode(' ', auth()->user()->name)[0] }} 👋" subtitle="Ringkasan aktivitas seluruh pengguna MealMate.">
        <a href="{{ route('admin.reports.index') }}" class="btn btn-soft"><i class="bi bi-file-earmark-pdf me-1"></i> Laporan</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i> Tambah Pengguna</a>
    </x-page-header>

    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-6 col-xl-3">
            <x-stat-card icon="people" label="Pengguna" :value="$stats['users']" hint="+ {{ $stats['admins'] }} admin" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card icon="journal-bookmark" tone="orange" label="Total Resep" :value="$stats['recipes']" hint="{{ $stats['public_recipes'] }} dibagikan publik" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card icon="calendar-week" tone="violet" label="Meal Plan Dibuat" :value="number_format($stats['meal_plans'], 0, ',', '.')" hint="{{ $stats['categories'] }} kategori menu" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card icon="cash-stack" tone="sky" label="Pengeluaran Tercatat" :value="rupiah_short($stats['expenses'])" hint="seluruh pengguna" />
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header">
                    <h6 class="card-title">Aktivitas meal plan 14 hari terakhir</h6>
                    <div class="small text-muted">Jumlah menu yang direncanakan per hari</div>
                </div>
                <div class="card-body"><div class="chart-box"><canvas id="activityChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header"><h6 class="card-title">Resep per kategori</h6></div>
                <div class="card-body">
                    <div class="chart-box sm"><canvas id="categoryChart"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header"><h6 class="card-title">Pendaftaran pengguna</h6></div>
                <div class="card-body"><div class="chart-box sm"><canvas id="regChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header"><h6 class="card-title"><i class="bi bi-fire text-accent me-1"></i> Resep terpopuler</h6></div>
                <div class="card-body pt-2">
                    <ol class="list-clean">
                        @foreach ($popularRecipes as $i => $recipe)
                            <li class="d-flex align-items-center gap-3 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                                <span class="fw-bold text-muted" style="width:1.2rem">{{ $i + 1 }}</span>
                                <x-recipe-thumb :recipe="$recipe" class="thumb-sm rounded-3 flex-shrink-0" style="width:42px;height:42px;aspect-ratio:auto" />
                                <div class="min-w-0 flex-grow-1">
                                    <a href="{{ route('recipes.show', $recipe) }}" class="fw-semibold text-body text-decoration-none d-block text-truncate">{{ $recipe->name }}</a>
                                    <div class="small text-muted text-truncate">oleh {{ $recipe->user->name }}</div>
                                </div>
                                <span class="badge badge-soft-success">{{ $recipe->meal_plans_count }}×</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title">Pengguna terbaru</h6>
                    <a href="{{ route('admin.users.index') }}" class="small fw-semibold">Kelola</a>
                </div>
                <div class="card-body pt-2">
                    @foreach ($latestUsers as $u)
                        <div class="d-flex align-items-center gap-3 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <span @class(['avatar avatar-sm', 'is-admin' => $u->isAdmin()])>{{ $u->initials() }}</span>
                            <div class="min-w-0 flex-grow-1">
                                <div class="fw-semibold text-truncate">{{ $u->name }}</div>
                                <div class="small text-muted">{{ $u->created_at->diffForHumans() }}</div>
                            </div>
                            <span class="badge {{ $u->isAdmin() ? 'badge-soft-violet' : 'badge-soft-secondary' }}">{{ $u->recipes_count }} resep</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.color = '#66766d';
        const activity = @json($planActivity);
        const reg = @json($registrations);
        const cats = @json($categories->map(fn ($c) => ['label' => $c->name, 'total' => $c->recipes_count, 'color' => $c->color]));

        new Chart(document.getElementById('activityChart'), {
            type: 'line',
            data: {
                labels: activity.map(d => d.label),
                datasets: [{ data: activity.map(d => d.total), borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,.12)', fill: true, tension: .35, pointRadius: 3, pointBackgroundColor: '#10b981' }]
            },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef2f0' } }, x: { grid: { display: false } } } }
        });

        new Chart(document.getElementById('categoryChart'), {
            type: 'doughnut',
            data: { labels: cats.map(c => c.label), datasets: [{ data: cats.map(c => c.total), backgroundColor: cats.map(c => c.color), borderWidth: 0 }] },
            options: { maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, font: { size: 11 } } } } }
        });

        new Chart(document.getElementById('regChart'), {
            type: 'bar',
            data: { labels: reg.map(d => d.label), datasets: [{ data: reg.map(d => d.total), backgroundColor: '#f97316', borderRadius: 8, maxBarThickness: 28 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef2f0' } }, x: { grid: { display: false } } } }
        });
    </script>
@endpush
