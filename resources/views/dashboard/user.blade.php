@extends('layouts.app')

@section('title', 'Dashboard')
@section('eyebrow', 'Ringkasan')

@php
    $hour = now()->hour;
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $budgetPct = $budget ? min(100, round($stats['month_expense'] / $budget * 100)) : null;
@endphp

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="card hero-card h-100">
                <div class="card-body d-flex flex-column flex-md-row gap-4 align-items-md-center">
                    <div class="flex-grow-1">
                        <div class="small opacity-75 mb-1">{{ now()->translatedFormat('l, d F Y') }}</div>
                        <h2 class="fw-bold mb-2">{{ $greeting }}, {{ explode(' ', auth()->user()->name)[0] }}! 👋</h2>
                        <p class="opacity-75 mb-3">
                            @if ($todayPlans->isEmpty())
                                Belum ada menu untuk hari ini. Yuk susun rencana makanmu.
                            @else
                                Ada {{ $todayPlans->count() }} menu terencana hari ini, {{ $todayPlans->where('is_done', true)->count() }} sudah dimasak.
                            @endif
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('meal-plans.index') }}" class="btn btn-light text-success"><i class="bi bi-calendar-plus me-1"></i> Atur Meal Plan</a>
                            <a href="{{ route('recipes.create') }}" class="btn btn-outline-light"><i class="bi bi-plus-lg me-1"></i> Resep Baru</a>
                        </div>
                    </div>
                    <div class="hero-emoji d-none d-md-block">🍱</div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title"><i class="bi bi-sun text-accent me-1"></i> Menu hari ini</h6>
                    <a href="{{ route('meal-plans.index') }}" class="small fw-semibold">Lihat planner</a>
                </div>
                <div class="card-body pt-2">
                    @forelse ($todayPlans as $plan)
                        <div @class(['meal-item', 'done' => $plan->is_done]) style="--cat: {{ $plan->recipe->category?->color ?? '#10b981' }}">
                            <i class="bi bi-{{ \App\Models\MealPlan::MEAL_ICONS[$plan->meal_type] }} text-muted"></i>
                            <div class="min-w-0 flex-grow-1">
                                <a href="{{ route('recipes.show', $plan->recipe) }}" class="meal-name text-truncate">{{ $plan->recipe->name }}</a>
                                <div class="meal-sub">{{ $plan->meal_type_label }} · {{ $plan->servings }} porsi</div>
                            </div>
                            <form method="POST" action="{{ route('meal-plans.toggle', $plan) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-icon {{ $plan->is_done ? 'btn-primary' : 'btn-soft' }}" data-bs-toggle="tooltip" title="{{ $plan->is_done ? 'Batalkan' : 'Tandai sudah dimasak' }}">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <x-empty-state icon="calendar-x" title="Kosong" text="Belum ada menu untuk hari ini." class="py-3" />
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-6 col-xl-3">
            <x-stat-card icon="journal-bookmark" label="Resep Saya" :value="$stats['recipes']" hint="tersimpan di koleksi" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card icon="calendar-check" tone="orange" label="Menu Minggu Ini" :value="$stats['week_done'].' / '.$stats['week_meals']" hint="sudah dimasak" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card icon="cart3" tone="violet" label="Belanja Tertunda" :value="$stats['shopping_pending'].' item'" hint="estimasi menu {{ rupiah($stats['week_cost']) }}" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card icon="wallet2" tone="sky" label="Pengeluaran Bulan Ini" :value="rupiah($stats['month_expense'])">
                @if ($budgetPct !== null)
                    <div class="progress mt-2" style="height:6px"><div class="progress-bar {{ $budgetPct >= 90 ? 'bg-danger' : '' }}" style="width: {{ $budgetPct }}%"></div></div>
                    <div class="stat-hint">{{ $budgetPct }}% dari {{ rupiah($budget) }}</div>
                @else
                    <div class="stat-hint"><a href="{{ route('profile.edit') }}">Atur budget</a></div>
                @endif
            </x-stat-card>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header">
                    <h6 class="card-title">Estimasi biaya menu minggu ini</h6>
                    <div class="small text-muted">Total {{ rupiah($stats['week_cost']) }} untuk {{ $stats['week_meals'] }} menu</div>
                </div>
                <div class="card-body"><div class="chart-box"><canvas id="dailyCostChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h6 class="card-title">Pengeluaran per kategori</h6>
                    <div class="small text-muted">{{ now()->translatedFormat('F Y') }}</div>
                </div>
                <div class="card-body">
                    @if ($stats['month_expense'] > 0)
                        <div class="chart-box sm"><canvas id="categoryChart"></canvas></div>
                        <div class="row g-2 mt-2 small">
                            @foreach ($expenseByCategory as $row)
                                <div class="col-6 d-flex justify-content-between">
                                    <span><span class="legend-dot" style="background: {{ $row['color'] }}"></span>{{ $row['label'] }}</span>
                                    <span class="fw-semibold">{{ rupiah($row['total']) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-empty-state icon="pie-chart" title="Belum ada pengeluaran" text="Catat pengeluaran pertamamu bulan ini.">
                            <a href="{{ route('expenses.create') }}" class="btn btn-primary btn-sm">Catat pengeluaran</a>
                        </x-empty-state>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header"><h6 class="card-title">Tren pengeluaran 6 bulan</h6></div>
                <div class="card-body"><div class="chart-box sm"><canvas id="monthlyChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title">Resep terbaru</h6>
                    <a href="{{ route('recipes.index') }}" class="small fw-semibold">Semua resep</a>
                </div>
                <div class="card-body">
                    @if ($latestRecipes->isEmpty())
                        <x-empty-state icon="journal-plus" title="Belum ada resep" text="Tambahkan resep favoritmu agar bisa dipakai di meal planner.">
                            <a href="{{ route('recipes.create') }}" class="btn btn-primary btn-sm">Tambah resep</a>
                        </x-empty-state>
                    @else
                        <div class="row g-3">
                            @foreach ($latestRecipes as $recipe)
                                <div class="col-sm-6">
                                    <a href="{{ route('recipes.show', $recipe) }}" class="d-flex gap-3 align-items-center text-decoration-none p-2 rounded-4 border h-100 card-hover">
                                        <x-recipe-thumb :recipe="$recipe" class="thumb-sm rounded-3 flex-shrink-0" style="width:64px;height:64px;aspect-ratio:auto" />
                                        <div class="min-w-0">
                                            <div class="fw-semibold text-body text-truncate">{{ $recipe->name }}</div>
                                            <div class="small text-muted">{{ $recipe->prep_time }} mnt · <span class="price-tag">{{ rupiah($recipe->estimated_cost) }}</span></div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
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
        const rp = (v) => 'Rp' + Number(v).toLocaleString('id-ID');
        const daily = @json($dailyCost);
        const monthly = @json($monthlyExpenses);
        const byCat = @json($expenseByCategory);

        new Chart(document.getElementById('dailyCostChart'), {
            type: 'bar',
            data: {
                labels: daily.map(d => d.label),
                datasets: [{ data: daily.map(d => d.total), backgroundColor: '#10b981', hoverBackgroundColor: '#059669', borderRadius: 10, maxBarThickness: 38 }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => rp(c.raw) } } },
                scales: { y: { beginAtZero: true, grid: { color: '#eef2f0' }, ticks: { callback: v => (v / 1000) + 'rb' } }, x: { grid: { display: false } } }
            }
        });

        new Chart(document.getElementById('monthlyChart'), {
            type: 'line',
            data: {
                labels: monthly.map(d => d.label),
                datasets: [{ data: monthly.map(d => d.total), borderColor: '#f97316', backgroundColor: 'rgba(249,115,22,.12)', fill: true, tension: .35, pointRadius: 4, pointBackgroundColor: '#f97316' }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => rp(c.raw) } } },
                scales: { y: { beginAtZero: true, grid: { color: '#eef2f0' }, ticks: { callback: v => (v / 1000) + 'rb' } }, x: { grid: { display: false } } }
            }
        });

        const catEl = document.getElementById('categoryChart');
        if (catEl) {
            new Chart(catEl, {
                type: 'doughnut',
                data: {
                    labels: byCat.map(d => d.label),
                    datasets: [{ data: byCat.map(d => d.total), backgroundColor: byCat.map(d => d.color), borderWidth: 0, hoverOffset: 6 }]
                },
                options: { maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => c.label + ': ' + rp(c.raw) } } } }
            });
        }
    </script>
@endpush
