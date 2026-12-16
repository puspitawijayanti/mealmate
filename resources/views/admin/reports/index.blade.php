@extends('layouts.app')

@section('title', 'Laporan Admin')
@section('eyebrow', 'Administrator')

@section('content')
    <x-page-header title="Laporan Admin" subtitle="Generate laporan PDF untuk seluruh data aplikasi." />

    <div class="row g-4">
        <div class="col-lg-6">
            <form method="GET" action="{{ route('admin.reports.users') }}" target="_blank" class="card h-100 tone-violet">
                <div class="card-body p-4">
                    <div class="stat-icon mb-3"><i class="bi bi-people"></i></div>
                    <h5 class="fw-bold">Rekap Pengguna</h5>
                    <p class="text-muted small">Daftar pengguna beserta jumlah resep, meal plan, budget, dan total pengeluaran masing-masing.</p>
                    <label class="form-label small" for="role">Filter role</label>
                    <select id="role" name="role" class="form-select mb-3">
                        <option value="">Semua role</option>
                        @foreach ($roles as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary flex-fill"><i class="bi bi-eye me-1"></i> Lihat PDF</button>
                        <button class="btn btn-soft flex-fill" name="download" value="1"><i class="bi bi-download me-1"></i> Unduh</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-lg-6">
            <form method="GET" action="{{ route('admin.reports.recipes') }}" target="_blank" class="card h-100 tone-orange">
                <div class="card-body p-4">
                    <div class="stat-icon mb-3"><i class="bi bi-journal-bookmark"></i></div>
                    <h5 class="fw-bold">Katalog Menu & Resep</h5>
                    <p class="text-muted small">Seluruh resep dengan kategori, pembuat, waktu masak, kalori, dan estimasi biaya.</p>
                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label small" for="category">Kategori</label>
                            <select id="category" name="category" class="form-select">
                                <option value="">Semua kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small" for="visibility">Visibilitas</label>
                            <select id="visibility" name="visibility" class="form-select">
                                <option value="">Semua</option>
                                <option value="public">Publik</option>
                                <option value="private">Pribadi</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary flex-fill"><i class="bi bi-eye me-1"></i> Lihat PDF</button>
                        <button class="btn btn-soft flex-fill" name="download" value="1"><i class="bi bi-download me-1"></i> Unduh</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
