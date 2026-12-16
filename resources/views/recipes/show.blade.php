@extends('layouts.app')

@section('title', $recipe->name)
@section('eyebrow', 'Detail Resep')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('recipes.index') }}" class="btn btn-soft btn-sm"><i class="bi bi-arrow-left me-1"></i> Semua resep</a>
        <div class="d-flex gap-2">
            @can('update', $recipe)
                <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-soft btn-sm"><i class="bi bi-pencil me-1"></i> Edit</a>
                <form method="POST" action="{{ route('recipes.destroy', $recipe) }}" data-confirm="Resep &quot;{{ $recipe->name }}&quot; beserta rencana menu yang memakainya akan dihapus.">
                    @csrf @method('DELETE')
                    <button class="btn btn-soft btn-sm text-danger"><i class="bi bi-trash3 me-1"></i> Hapus</button>
                </form>
            @endcan
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-4 border-0"><i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card overflow-hidden mb-4">
                <div class="recipe-hero">
                    <x-recipe-thumb :recipe="$recipe">
                        <div class="thumb-badges">
                            @if ($recipe->category)
                                <span class="glass-badge"><i class="bi bi-{{ $recipe->category->icon }} me-1"></i>{{ $recipe->category->name }}</span>
                            @else
                                <span></span>
                            @endif
                            <span class="glass-badge">
                                @if ($recipe->is_public)<i class="bi bi-globe2 me-1"></i>Publik @else<i class="bi bi-lock me-1"></i>Pribadi @endif
                            </span>
                        </div>
                    </x-recipe-thumb>
                </div>
                <div class="card-body p-4">
                    <h1 class="h3 fw-bold mb-2">{{ $recipe->name }}</h1>
                    <p class="text-muted mb-3">{{ $recipe->description ?: 'Belum ada deskripsi untuk menu ini.' }}</p>
                    <div class="d-flex align-items-center gap-2 small text-muted mb-4">
                        <span class="avatar avatar-sm">{{ $recipe->user->initials() }}</span>
                        <span>oleh <strong class="text-body">{{ $recipe->user->name }}</strong></span>
                        <span class="divider-dot">diperbarui {{ $recipe->updated_at->diffForHumans() }}</span>
                    </div>
                    <div class="row g-2 g-md-3">
                        <div class="col-6 col-md-3"><div class="info-tile"><i class="bi bi-clock"></i><div class="v">{{ $recipe->prep_time }} mnt</div><div class="l">Waktu</div></div></div>
                        <div class="col-6 col-md-3"><div class="info-tile"><i class="bi bi-people"></i><div class="v">{{ $recipe->servings }} porsi</div><div class="l">Porsi</div></div></div>
                        <div class="col-6 col-md-3"><div class="info-tile"><i class="bi bi-lightning-charge"></i><div class="v">{{ $recipe->calories ? $recipe->calories.' kkal' : '-' }}</div><div class="l">Kalori</div></div></div>
                        <div class="col-6 col-md-3"><div class="info-tile"><i class="bi bi-bar-chart"></i><div class="v">{{ $recipe->difficulty_label }}</div><div class="l">Kesulitan</div></div></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h6 class="card-title"><i class="bi bi-list-ol text-primary me-1"></i> Langkah memasak</h6></div>
                <div class="card-body">
                    @if ($recipe->steps->isEmpty())
                        <p class="text-muted mb-0">Langkah memasak belum ditulis.</p>
                    @else
                        <ol class="steps">
                            @foreach ($recipe->steps as $step)
                                <li>{{ $step }}</li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4 tone-green">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-end mb-3">
                        <div>
                            <div class="stat-label">Estimasi biaya</div>
                            <div class="stat-value text-primary">{{ rupiah($recipe->estimated_cost) }}</div>
                        </div>
                        <div class="text-end">
                            <div class="stat-label">Per porsi</div>
                            <div class="fw-bold">{{ rupiah($recipe->costPerServing()) }}</div>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#quickPlanModal">
                        <i class="bi bi-calendar-plus me-1"></i> Tambah ke Meal Plan
                    </button>
                    @if ($timesPlanned)
                        <div class="small text-muted text-center mt-2">Sudah kamu rencanakan {{ $timesPlanned }}× sebelumnya</div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title"><i class="bi bi-basket text-primary me-1"></i> Bahan</h6>
                    <span class="badge badge-soft-secondary">{{ $recipe->ingredients->count() }} item</span>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($recipe->ingredients as $ingredient)
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-3 px-3 py-2">
                            <div class="min-w-0">
                                <div class="fw-semibold">{{ $ingredient->name }}</div>
                                @if ($ingredient->quantity || $ingredient->unit)
                                    <div class="small text-muted">{{ qty($ingredient->quantity) }} {{ $ingredient->unit }}</div>
                                @endif
                            </div>
                            <span class="small fw-semibold text-nowrap">{{ $ingredient->price ? rupiah($ingredient->price) : '-' }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- Modal tambah ke meal plan --}}
    <div class="modal fade" id="quickPlanModal" tabindex="-1" aria-labelledby="quickPlanLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('meal-plans.store') }}" class="modal-content">
                @csrf
                <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="quickPlanLabel">Rencanakan "{{ $recipe->name }}"</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="plan_date">Tanggal</label>
                            <input type="date" class="form-control" id="plan_date" name="plan_date" value="{{ now()->toDateString() }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="meal_type">Waktu makan</label>
                            <select class="form-select" id="meal_type" name="meal_type" required>
                                @foreach ($mealTypes as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="servings">Jumlah porsi</label>
                            <input type="number" class="form-control" id="servings" name="servings" value="{{ $recipe->servings }}" min="1" max="50" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="notes">Catatan</label>
                            <input type="text" class="form-control" id="notes" name="notes" maxlength="255" placeholder="Opsional">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary"><i class="bi bi-calendar-check me-1"></i> Simpan ke Planner</button>
                </div>
            </form>
        </div>
    </div>
@endsection
