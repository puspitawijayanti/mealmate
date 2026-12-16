@extends('layouts.app')

@section('title', 'Laporan PDF')
@section('eyebrow', 'Laporan')

@php($query = ['from' => $from->toDateString(), 'to' => $to->toDateString()])

@section('content')
    <x-page-header title="Laporan Rencana Menu & Biaya" subtitle="Pilih periode, lihat ringkasannya, lalu cetak atau unduh sebagai PDF." />

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header"><h6 class="card-title"><i class="bi bi-calendar-range text-primary me-1"></i> Periode laporan</h6></div>
                <div class="card-body">
                    <form method="GET" novalidate>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small" for="from">Dari</label>
                                <input type="date" id="from" name="from" value="{{ $from->toDateString() }}" @class(['form-control', 'is-invalid' => $errors->has('from')]) required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small" for="to">Sampai</label>
                                <input type="date" id="to" name="to" value="{{ $to->toDateString() }}" @class(['form-control', 'is-invalid' => $errors->has('to')]) required>
                            </div>
                        </div>
                        @if ($errors->any())
                            <div class="small text-danger mb-2">{{ $errors->first() }}</div>
                        @endif
                        <button class="btn btn-soft w-100 mb-3"><i class="bi bi-arrow-repeat me-1"></i> Perbarui ringkasan</button>
                    </form>

                    <div class="small-caps mb-2">Pilihan cepat</div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($presets as $label => [$pFrom, $pTo])
                            @php($active = $pFrom->isSameDay($from) && $pTo->isSameDay($to))
                            <a href="{{ route('reports.index', ['from' => $pFrom->toDateString(), 'to' => $pTo->toDateString()]) }}" class="btn btn-sm {{ $active ? 'btn-primary' : 'btn-soft' }}">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card hero-card">
                <div class="card-body">
                    <i class="bi bi-file-earmark-pdf fs-1"></i>
                    <h5 class="fw-bold mt-2">Siap dicetak</h5>
                    <p class="small opacity-75">{{ $from->translatedFormat('d M Y') }} – {{ $to->translatedFormat('d M Y') }}<br>Berisi rencana menu, estimasi biaya, daftar belanja &amp; pengeluaran.</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('reports.meal-plan', $query) }}" target="_blank" class="btn btn-light text-success"><i class="bi bi-eye me-1"></i> Lihat PDF</a>
                        <a href="{{ route('reports.meal-plan', [...$query, 'download' => 1]) }}" class="btn btn-outline-light"><i class="bi bi-download me-1"></i> Unduh PDF</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3"><x-stat-card icon="egg-fried" label="Menu" :value="$preview['totals']['meals']" hint="{{ $preview['totals']['done'] }} dimasak" /></div>
                <div class="col-6 col-md-3"><x-stat-card icon="cash-coin" tone="orange" label="Estimasi menu" :value="rupiah($preview['totals']['plan_cost'])" /></div>
                <div class="col-6 col-md-3"><x-stat-card icon="cart3" tone="violet" label="Belanja" :value="rupiah($preview['totals']['shopping'])" /></div>
                <div class="col-6 col-md-3"><x-stat-card icon="wallet2" tone="sky" label="Pengeluaran" :value="rupiah($preview['totals']['expenses'])" /></div>
            </div>

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title">Preview rencana menu</h6>
                    <span class="badge badge-soft-secondary">{{ $preview['plans']->count() }} menu</span>
                </div>
                @if ($preview['plans']->isEmpty())
                    <x-empty-state icon="calendar-x" title="Tidak ada menu pada periode ini" class="py-4" />
                @else
                    <div class="table-responsive" style="max-height: 420px">
                        <table class="table align-middle">
                            <thead class="sticky-top">
                                <tr><th>Tanggal</th><th>Waktu</th><th>Menu</th><th class="text-center">Porsi</th><th class="text-end">Biaya</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($preview['plans'] as $plan)
                                    <tr>
                                        <td class="text-nowrap small">{{ $plan->plan_date->translatedFormat('D, d M') }}</td>
                                        <td><span class="chip">{{ $plan->meal_type_label }}</span></td>
                                        <td class="fw-semibold">{{ $plan->recipe->name }} @if ($plan->is_done)<i class="bi bi-check-circle-fill text-primary small"></i>@endif</td>
                                        <td class="text-center">{{ $plan->servings }}</td>
                                        <td class="text-end text-nowrap">{{ rupiah($plan->estimated_cost) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title">Pengeluaran pada periode ini</h6>
                    <span class="fw-bold">{{ rupiah($preview['totals']['expenses']) }}</span>
                </div>
                <div class="card-body">
                    @forelse ($preview['expenseByCategory'] as $row)
                        @php($pct = $preview['totals']['expenses'] ? round($row['total'] / $preview['totals']['expenses'] * 100) : 0)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1"><span class="fw-semibold">{{ $row['label'] }}</span><span>{{ rupiah($row['total']) }} · {{ $pct }}%</span></div>
                            <div class="progress" style="height: 8px"><div class="progress-bar" style="width: {{ $pct }}%"></div></div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada pengeluaran tercatat pada periode ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
