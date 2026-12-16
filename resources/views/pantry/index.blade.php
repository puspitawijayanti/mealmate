@extends('layouts.app')

@section('title', 'My Pantry')
@section('eyebrow', 'Persediaan dapur')

@section('content')

<x-page-header
    title="My Pantry 🥑"
    subtitle="Catat bahan yang ada di dapurmu agar belanja lebih hemat."
>
    <a href="{{ route('pantry.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah bahan
    </a>
</x-page-header>

{{-- PANTRY STATISTICS --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-xl-3">
        <x-stat-card
            icon="basket2"
            label="Total bahan"
            :value="$summary['total']"
            hint="tersimpan di pantry"
            tone="green"
        />
    </div>

    <div class="col-6 col-xl-3">
        <x-stat-card
            icon="exclamation-circle"
            label="Stok menipis"
            :value="$summary['low']"
            hint="perlu ditambah"
            tone="orange"
        />
    </div>

    <div class="col-6 col-xl-3">
        <x-stat-card
            icon="clock-history"
            label="Segera kedaluwarsa"
            :value="$summary['expiring']"
            hint="dalam 7 hari"
            tone="violet"
        />
    </div>

    <div class="col-6 col-xl-3">
        <x-stat-card
            icon="calendar-x"
            label="Kedaluwarsa"
            :value="$summary['expired']"
            hint="perlu dicek"
            tone="rose"
        />
    </div>

</div>

{{-- REMINDER --}}
<div class="pantry-tip mb-4">

    <span class="pantry-tip-icon">
        <i class="bi bi-lightbulb"></i>
    </span>

    <div>
        <div class="fw-bold">
            Little kitchen reminder ✨
        </div>

        <div class="small text-muted">
            Update stok setelah belanja atau memasak.
            Yuk, gunakan bahan yang sudah tersedia sebelum membeli lagi!
        </div>
    </div>

</div>

{{-- SEARCH & FILTER --}}
<form method="GET" class="filter-bar mb-4">

    <div class="row g-2 align-items-end">

        <div class="col-lg-6">

            <label class="form-label small text-muted">
                Cari bahan
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>

                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    class="form-control"
                    placeholder="Mis. telur, susu, bayam..."
                >

            </div>

        </div>

        <div class="col-sm-7 col-lg-4">

            <label class="form-label small text-muted">
                Kondisi stok
            </label>

            <select name="status" class="form-select">

                <option value="">Semua bahan</option>

                <option value="low"
                    @selected(request('status') === 'low')>
                    Stok menipis
                </option>

                <option value="expiring"
                    @selected(request('status') === 'expiring')>
                    Segera kedaluwarsa
                </option>

                <option value="expired"
                    @selected(request('status') === 'expired')>
                    Sudah kedaluwarsa
                </option>

            </select>

        </div>

        <div class="col-sm-5 col-lg-2 d-flex gap-2">

            <button class="btn btn-primary flex-fill">
                <i class="bi bi-funnel me-1"></i>
                Filter
            </button>

            @if (request()->hasAny(['q', 'status']))

                <a
                    href="{{ route('pantry.index') }}"
                    class="btn btn-soft btn-icon"
                >
                    <i class="bi bi-x-lg"></i>
                </a>

            @endif

        </div>

    </div>

</form>

{{-- EMPTY STATE --}}
@if ($items->isEmpty())

    <div class="card">

        <x-empty-state
            icon="basket2"
            title="Pantry masih kosong"
            text="Yuk catat bahan makanan yang tersedia di dapurmu."
        >
            <a href="{{ route('pantry.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah bahan pertama
            </a>
        </x-empty-state>

    </div>

@else

    {{-- INGREDIENT CARDS --}}
    <div class="row g-3">

        @foreach ($items as $item)

            @php
                $statusClass = match ($item->stockStatus()) {
                    'Kedaluwarsa' => 'badge-soft-danger',
                    'Segera kedaluwarsa' => 'badge-soft-warning',
                    'Stok menipis' => 'badge-soft-orange',
                    default => 'badge-soft-success',
                };

                $statusIcon = match ($item->stockStatus()) {
                    'Kedaluwarsa' => 'calendar-x',
                    'Segera kedaluwarsa' => 'clock-history',
                    'Stok menipis' => 'exclamation-circle',
                    default => 'check-circle',
                };
            @endphp

            <div class="col-md-6 col-xl-4">

                <article class="card pantry-item-card h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">

                            <div class="pantry-food-icon">
                                <i class="bi bi-egg-fried"></i>
                            </div>

                            <span class="badge {{ $statusClass }}">
                                <i class="bi bi-{{ $statusIcon }} me-1"></i>
                                {{ $item->stockStatus() }}
                            </span>

                        </div>

                        <h5 class="fw-bold mb-1">
                            {{ $item->name }}
                        </h5>

                        <div class="pantry-quantity mb-3">

                            {{ rtrim(rtrim(number_format((float) $item->quantity, 2, ',', '.'), '0'), ',') }}

                            <span>{{ $item->unit }}</span>

                        </div>

                        <div class="pantry-meta">

                            @if ($item->minimum_stock > 0)
                                <span>
                                    <i class="bi bi-speedometer2"></i>
                                    Minimum {{ $item->minimum_stock }}
                                    {{ $item->unit }}
                                </span>
                            @endif

                            @if ($item->location)
                                <span>
                                    <i class="bi bi-geo-alt"></i>
                                    {{ $item->location }}
                                </span>
                            @endif

                            @if ($item->expiry_date)
                                <span>
                                    <i class="bi bi-calendar-event"></i>
                                    Kedaluwarsa
                                    {{ $item->expiry_date->translatedFormat('d M Y') }}
                                </span>
                            @else
                                <span>
                                    <i class="bi bi-calendar-check"></i>
                                    Tanpa tanggal kedaluwarsa
                                </span>
                            @endif

                        </div>

                        @if ($item->notes)
                            <p class="small text-muted mt-3 mb-0">
                                {{ $item->notes }}
                            </p>
                        @endif

                    </div>

                    <div class="card-footer bg-transparent d-flex justify-content-end gap-2 px-3 py-3">

                        <a
                            href="{{ route('pantry.edit', $item) }}"
                            class="btn btn-soft btn-sm"
                        >
                            <i class="bi bi-pencil me-1"></i>
                            Edit
                        </a>

                        <form
                            method="POST"
                            action="{{ route('pantry.destroy', $item) }}"
                            onsubmit="return confirm('Hapus {{ addslashes($item->name) }} dari pantry?')"
                        >

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-soft btn-sm text-danger">
                                <i class="bi bi-trash3 me-1"></i>
                                Hapus
                            </button>

                        </form>

                    </div>

                </article>

            </div>

        @endforeach

    </div>

    @if ($items->hasPages())
        <div class="mt-4">
            {{ $items->links() }}
        </div>
    @endif

@endif

@endsection