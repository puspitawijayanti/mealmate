@extends('layouts.app')

@section('title', 'Daftar Belanja')
@section('eyebrow', 'Belanja Mingguan')

@php
    $progress = $summary['total'] ? round($summary['purchased'] / $summary['total'] * 100) : 0;
    $week = $weekStart->toDateString();
@endphp

@section('content')
    <x-page-header title="Smart Shopping List" subtitle="Belanja lebih cerdas dengan menghitung kebutuhan menu dan seluruh stok yang tersedia di My Pantry.">
        <form method="POST" action="{{ route('shopping.generate') }}" data-confirm="Daftar belanja akan dihitung ulang berdasarkan kebutuhan Meal Planner dan seluruh stok My Pantry. Item yang sudah dibeli tetap dipertahankan. Lanjutkan?">
            @csrf
            <input type="hidden" name="week" value="{{ $week }}">
            <button class="btn btn-soft"><i class="bi bi-stars me-1"></i>Smart Generate</button>
        </form>
        <form method="POST" action="{{ route('shopping.record-expense') }}" data-confirm="Total item yang sudah dibeli ({{ rupiah($summary['spent']) }}) akan dicatat sebagai pengeluaran hari ini.">
            @csrf
            <input type="hidden" name="week" value="{{ $week }}">
            <button class="btn btn-accent" @disabled(! $summary['spent'])><i class="bi bi-receipt me-1"></i> Catat Pengeluaran</button>
        </form>
    </x-page-header>

    <div class="mb-4">
        <x-week-nav route="shopping.index" :week-start="$weekStart" :week-end="$weekEnd" />
    </div>
    <div class="smart-shopping-tip mb-4">
        <div class="smart-shopping-icon"><i class="bi bi-stars"></i></div>
        <div>
            <div class="fw-bold">Shopping smarter, not more! 🌿</div>
            <div class="small text-muted"> Smart Shopping List akan membandingkan kebutuhan bahan dari Meal Planner dengan seluruh stok My Pantry. Satuan seperti kg dan gram juga akan dikonversi otomatis.</div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-4 order-lg-2">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-end mb-2">
                        <div>
                            <div class="stat-label">Progres belanja</div>
                            <div class="stat-value">{{ $summary['purchased'] }}<span class="text-muted fs-6 fw-semibold"> / {{ $summary['total'] }} item</span></div>
                        </div>
                        <span class="badge badge-soft-success fs-6">{{ $progress }}%</span>
                    </div>
                    <div class="progress mb-3" style="height: 10px"><div class="progress-bar" style="width: {{ $progress }}%"></div></div>
                    <div class="d-flex justify-content-between small py-2 border-top">
                        <span class="text-muted">Estimasi total</span><span class="fw-bold">{{ rupiah($summary['estimated']) }}</span>
                    </div>
                    <div class="d-flex justify-content-between small py-2 border-top">
                        <span class="text-muted">Sudah dibeli</span><span class="fw-bold text-primary">{{ rupiah($summary['spent']) }}</span>
                    </div>
                    <div class="d-flex justify-content-between small pt-2 border-top">
                        <span class="text-muted">Sisa</span><span class="fw-bold text-accent">{{ rupiah($summary['estimated'] - $summary['spent']) }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h6 class="card-title"><i class="bi bi-plus-circle text-primary me-1"></i> Tambah item manual</h6></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('shopping.store') }}" novalidate>
                        @csrf
                        <input type="hidden" name="week" value="{{ $week }}">
                        <div class="mb-2">
                            <input type="text" name="name" value="{{ old('name') }}" @class(['form-control', 'is-invalid' => $errors->has('name')]) placeholder="Nama item, mis. Minyak goreng" maxlength="100" required aria-label="Nama item">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <input type="number" step="0.01" min="0" name="quantity" value="{{ old('quantity') }}" @class(['form-control', 'is-invalid' => $errors->has('quantity')]) placeholder="Jumlah" aria-label="Jumlah">
                                @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <input type="text" name="unit" value="{{ old('unit') }}" @class(['form-control', 'is-invalid' => $errors->has('unit')]) placeholder="Satuan" maxlength="20" aria-label="Satuan">
                            </div>
                        </div>
                        <div class="input-group mb-2 has-validation">
                            <span class="input-group-text">Rp</span>
                            <input type="number" min="0" step="500" name="estimated_price" value="{{ old('estimated_price') }}" @class(['form-control', 'is-invalid' => $errors->has('estimated_price')]) placeholder="Estimasi harga" aria-label="Estimasi harga">
                            @error('estimated_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <input type="text" name="note" value="{{ old('note') }}" class="form-control mb-3" placeholder="Catatan (opsional)" maxlength="255" aria-label="Catatan">
                        <button class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i> Tambahkan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8 order-lg-1">
            <div class="card">
                <div class="card-header">
                    <form method="GET" class="row g-2 align-items-center">
                        <input type="hidden" name="week" value="{{ $week }}">
                        <div class="col-sm-7">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari item belanja...">
                            </div>
                        </div>
                        <div class="col-sm-5">
                            <select name="status" class="form-select form-select-sm" data-autosubmit aria-label="Status">
                                <option value="">Semua status</option>
                                <option value="pending" @selected(request('status') === 'pending')>Belum dibeli</option>
                                <option value="purchased" @selected(request('status') === 'purchased')>Sudah dibeli</option>
                            </select>
                        </div>
                    </form>
                </div>

                @forelse ($items as $item)
                    <div @class(['shop-item', 'purchased' => $item->is_purchased])>
                        <form method="POST" action="{{ route('shopping.toggle', $item) }}">
                            @csrf @method('PATCH')
                            <button class="shop-check" aria-label="{{ $item->is_purchased ? 'Tandai belum dibeli' : 'Tandai sudah dibeli' }}"><i class="bi bi-check-lg"></i></button>
                        </form>
                        <div class="min-w-0 flex-grow-1">
                            <div class="shop-name text-truncate">{{ $item->name }}</div>
                            <div class="small text-muted d-flex flex-wrap gap-2">
                                @if ($item->quantity || $item->unit)
                                    <span>{{ qty($item->quantity) }} {{ $item->unit }}</span>
                                @endif
                                @if ($item->source === 'meal_plan')
                                    <span class="badge badge-soft-success"><i class="bi bi-magic"></i> dari planner</span>
                                @endif
                                @if ($item->note)
                                    <span class="text-truncate"><i class="bi bi-chat-left-text me-1"></i>{{ $item->note }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="fw-semibold text-nowrap small">{{ rupiah($item->estimated_price) }}</div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-icon border-0" data-bs-toggle="dropdown" aria-label="Aksi"><i class="bi bi-three-dots-vertical"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('shopping.edit', $item) }}"><i class="bi bi-pencil"></i> Edit</a></li>
                                <li>
                                    <form method="POST" action="{{ route('shopping.destroy', $item) }}" data-confirm="Hapus &quot;{{ $item->name }}&quot; dari daftar belanja?">
                                        @csrf @method('DELETE')
                                        <button class="dropdown-item text-danger"><i class="bi bi-trash3"></i> Hapus</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                @empty
                    @if (request()->hasAny(['q', 'status']) && $summary['total'])
                        <x-empty-state icon="search" title="Tidak ditemukan" text="Tidak ada item yang cocok dengan pencarian." />
                    @else
                        <x-empty-state icon="cart" title="Daftar belanja masih kosong"
                                       :text="$plannedMeals ? 'Ada '.$plannedMeals.' menu di planner minggu ini. Generate daftar belanja otomatis dari bahan-bahannya.' : 'Tambahkan menu di meal planner dulu, atau tambah item belanja manual.'">
                            @if ($plannedMeals)
                                <form method="POST" action="{{ route('shopping.generate') }}">
                                    @csrf
                                    <input type="hidden" name="week" value="{{ $week }}">
                                    <button class="btn btn-primary"><i class="bi bi-magic me-1"></i> Generate sekarang</button>
                                </form>
                            @else
                                <a href="{{ route('meal-plans.index', ['week' => $week]) }}" class="btn btn-primary">Buka Meal Planner</a>
                            @endif
                        </x-empty-state>
                    @endif
                @endforelse
            </div>
        </div>
    </div>
@endsection
