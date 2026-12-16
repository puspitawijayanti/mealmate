@extends('layouts.app')

@section('title', 'Pengeluaran')
@section('eyebrow', 'Keuangan Makan')

@php($budgetPct = $budget ? min(100, round($monthTotal / $budget * 100)) : null)

@section('content')
    <x-page-header title="Catatan Pengeluaran" subtitle="Pantau uang yang keluar untuk belanja bahan, makan di luar, dan jajan.">
        <a href="{{ route('expenses.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Catat Pengeluaran</a>
    </x-page-header>

    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-md-4">
            <x-stat-card icon="calendar-month" tone="orange" :label="'Bulan '.now()->translatedFormat('F')" :value="rupiah($monthTotal)">
                @if ($budgetPct !== null)
                    <div class="progress mt-2" style="height: 6px"><div class="progress-bar {{ $budgetPct >= 90 ? 'bg-danger' : '' }}" style="width: {{ $budgetPct }}%"></div></div>
                    <div class="stat-hint">{{ $budgetPct }}% dari budget {{ rupiah($budget) }}</div>
                @endif
            </x-stat-card>
        </div>
        <div class="col-6 col-md-4">
            <x-stat-card icon="funnel" tone="violet" label="Total sesuai filter" :value="rupiah($filteredTotal)" hint="{{ $filteredCount }} transaksi" />
        </div>
        <div class="col-6 col-md-4">
            <x-stat-card icon="piggy-bank" tone="sky" label="Sisa budget" :value="$budget ? rupiah(max(0, $budget - $monthTotal)) : '-'" :hint="$budget ? 'bulan ini' : 'budget belum diatur'" />
        </div>
    </div>

    <form method="GET" class="filter-bar mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-lg-4">
                <label class="form-label small text-muted mb-1" for="q">Cari</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Keterangan atau catatan...">
                </div>
            </div>
            <div class="col-sm-4 col-lg-2">
                <label class="form-label small text-muted mb-1" for="category">Kategori</label>
                <select id="category" name="category" class="form-select">
                    <option value="">Semua</option>
                    @foreach ($categories as $key => $label)
                        <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-sm-4 col-lg-2">
                <label class="form-label small text-muted mb-1" for="from">Dari</label>
                <input type="date" id="from" name="from" value="{{ request('from') }}" @class(['form-control', 'is-invalid' => $errors->has('from')])>
            </div>
            <div class="col-6 col-sm-4 col-lg-2">
                <label class="form-label small text-muted mb-1" for="to">Sampai</label>
                <input type="date" id="to" name="to" value="{{ request('to') }}" @class(['form-control', 'is-invalid' => $errors->has('to')])>
            </div>
            <div class="col-lg-2 d-flex gap-2">
                <button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Filter</button>
                @if (request()->hasAny(['q', 'category', 'from', 'to']))
                    <a href="{{ route('expenses.index') }}" class="btn btn-soft btn-icon" data-bs-toggle="tooltip" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </div>
        @if ($errors->any())
            <div class="small text-danger mt-2">{{ $errors->first() }}</div>
        @endif
    </form>

    <div class="card">
        @if ($expenses->isEmpty())
            <x-empty-state icon="receipt" title="Belum ada pengeluaran" text="Catat pengeluaran makanmu supaya bisa dipantau dan masuk ke laporan PDF.">
                <a href="{{ route('expenses.create') }}" class="btn btn-primary">Catat sekarang</a>
            </x-empty-state>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Kategori</th>
                            <th class="text-end">Nominal</th>
                            <th class="text-end" style="width: 100px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($expenses as $expense)
                            <tr>
                                <td class="text-nowrap">
                                    <div class="fw-semibold">{{ $expense->spent_at->translatedFormat('d M Y') }}</div>
                                    <div class="small text-muted">{{ $expense->spent_at->translatedFormat('l') }}</div>
                                </td>
                                <td style="min-width: 200px">
                                    <div class="fw-semibold">{{ $expense->title }}</div>
                                    @if ($expense->notes)
                                        <div class="small text-muted">{{ $expense->notes }}</div>
                                    @endif
                                </td>
                                <td><span class="chip chip-cat" style="--cat: {{ $expense->category_color }}">{{ $expense->category_label }}</span></td>
                                <td class="text-end fw-bold text-nowrap">{{ rupiah($expense->amount) }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-soft btn-sm btn-icon" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="d-inline" data-confirm="Hapus pengeluaran &quot;{{ $expense->title }}&quot;?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-soft btn-sm btn-icon text-danger" data-bs-toggle="tooltip" title="Hapus"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($expenses->hasPages())
                <div class="card-footer bg-transparent p-3">{{ $expenses->links() }}</div>
            @endif
        @endif
    </div>
@endsection
