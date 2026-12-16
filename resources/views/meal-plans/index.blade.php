@extends('layouts.app')

@section('title', 'Meal Planner')
@section('eyebrow', 'Rencana Mingguan')

@section('content')
    <x-page-header title="Meal Planner Mingguan" subtitle="Susun menu sarapan sampai makan malam untuk 7 hari.">
        <a href="{{ route('reports.meal-plan', ['from' => $weekStart->toDateString(), 'to' => $weekEnd->toDateString()]) }}" target="_blank" class="btn btn-soft">
            <i class="bi bi-file-earmark-pdf me-1"></i> PDF Minggu Ini
        </a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPlanModal" data-date="{{ now()->between($weekStart, $weekEnd) ? now()->toDateString() : $weekStart->toDateString() }}">
            <i class="bi bi-plus-lg me-1"></i> Tambah Menu
        </button>
    </x-page-header>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <x-week-nav route="meal-plans.index" :week-start="$weekStart" :week-end="$weekEnd" />

        <form method="GET" class="d-flex gap-2 align-items-center">
            <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
            <select name="meal_type" class="form-select form-select-sm" data-autosubmit aria-label="Filter waktu makan" style="min-width: 180px">
                <option value="">Semua waktu makan</option>
                @foreach ($mealTypes as $key => $label)
                    <option value="{{ $key }}" @selected(request('meal_type') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-6 col-lg-3"><x-stat-card icon="egg-fried" label="Total menu" :value="$summary['total']" hint="{{ $summary['recipes'] }} resep berbeda" /></div>
        <div class="col-6 col-lg-3"><x-stat-card icon="check2-circle" tone="violet" label="Sudah dimasak" :value="$summary['done'].' / '.$summary['total']" /></div>
        <div class="col-6 col-lg-3"><x-stat-card icon="cash-coin" tone="orange" label="Estimasi biaya" :value="rupiah($summary['cost'])" /></div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card tone-sky">
                <div class="card-body align-items-center">
                    <div class="stat-icon"><i class="bi bi-cart-plus"></i></div>
                    <div class="min-w-0 flex-grow-1">
                        <div class="stat-label mb-1">Daftar belanja</div>
                        <form method="POST" action="{{ route('shopping.generate') }}">
                            @csrf
                            <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
                            <button class="btn btn-sm btn-outline-primary w-100" @disabled(! $summary['total'])>Generate otomatis</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-xl-3 row-cols-xxl-4">
        @foreach ($days as $day)
            @php($date = $day['date'])
            <div class="col">
                <div @class(['card day-card', 'is-today' => $date->isToday(), 'is-past' => $date->isPast() && ! $date->isToday()])>
                    <div class="card-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="day-num">{{ $date->format('d') }}</div>
                            <div>
                                <div class="day-name">{{ $date->translatedFormat('l') }}</div>
                                <div class="day-date">{{ $date->translatedFormat('M Y') }}</div>
                            </div>
                        </div>
                        <div class="text-end">
                            @if ($date->isToday())
                                <span class="badge bg-primary mb-1">Hari ini</span>
                            @endif
                            <div class="small fw-bold {{ $day['cost'] ? 'text-primary' : 'text-muted' }}">{{ rupiah($day['cost']) }}</div>
                        </div>
                    </div>
                    <div class="card-body py-1">
                        @foreach ($mealTypes as $type => $label)
                            @continue(request('meal_type') && request('meal_type') !== $type)
                            <div class="slot">
                                <div class="slot-label"><i class="bi bi-{{ \App\Models\MealPlan::MEAL_ICONS[$type] }}"></i> {{ $label }}</div>
                                @foreach ($day['plans'][$type] ?? [] as $plan)
                                    <div @class(['meal-item', 'done' => $plan->is_done]) style="--cat: {{ $plan->recipe->category?->color ?? '#10b981' }}">
                                        <form method="POST" action="{{ route('meal-plans.toggle', $plan) }}">
                                            @csrf @method('PATCH')
                                            <button class="shop-check" style="width:22px;height:22px;border-radius:7px; {{ $plan->is_done ? 'background:var(--mm-primary);border-color:var(--mm-primary);color:#fff' : '' }}" aria-label="Tandai sudah dimasak" data-bs-toggle="tooltip" title="{{ $plan->is_done ? 'Batalkan' : 'Sudah dimasak' }}">
                                                <i class="bi bi-check-lg small"></i>
                                            </button>
                                        </form>
                                        <div class="min-w-0 flex-grow-1">
                                            <a href="{{ route('recipes.show', $plan->recipe) }}" class="meal-name text-truncate">{{ $plan->recipe->name }}</a>
                                            <div class="meal-sub">{{ $plan->servings }} porsi · {{ rupiah($plan->estimated_cost) }}@if ($plan->notes) · <i class="bi bi-chat-left-text" data-bs-toggle="tooltip" title="{{ $plan->notes }}"></i>@endif</div>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-icon border-0" data-bs-toggle="dropdown" aria-label="Aksi"><i class="bi bi-three-dots-vertical"></i></button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="{{ route('meal-plans.edit', $plan) }}"><i class="bi bi-pencil"></i> Edit</a></li>
                                                <li><a class="dropdown-item" href="{{ route('recipes.show', $plan->recipe) }}"><i class="bi bi-eye"></i> Lihat resep</a></li>
                                                <li>
                                                    <form method="POST" action="{{ route('meal-plans.destroy', $plan) }}" data-confirm="Hapus {{ $plan->recipe->name }} dari rencana {{ $date->translatedFormat('l') }}?">
                                                        @csrf @method('DELETE')
                                                        <button class="dropdown-item text-danger"><i class="bi bi-trash3"></i> Hapus</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                @endforeach
                                <button type="button" class="slot-add" data-bs-toggle="modal" data-bs-target="#addPlanModal" data-date="{{ $date->toDateString() }}" data-meal-type="{{ $type }}">
                                    <i class="bi bi-plus"></i> Tambah
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Modal tambah menu --}}
    <div class="modal fade" id="addPlanModal" tabindex="-1" aria-labelledby="addPlanLabel" aria-hidden="true" data-open="{{ $errors->any() ? 1 : 0 }}">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('meal-plans.store') }}" class="modal-content" novalidate>
                @csrf
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold" id="addPlanLabel">Tambah menu ke planner</h5>
                        <div class="small text-muted">Pilih dari resepmu atau resep komunitas.</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @if ($recipes->isEmpty())
                        <x-empty-state icon="journal-plus" title="Belum ada resep" text="Buat resep dulu agar bisa ditambahkan ke meal planner." class="py-2">
                            <a href="{{ route('recipes.create') }}" class="btn btn-primary btn-sm">Buat resep</a>
                        </x-empty-state>
                    @endif
                    <div class="mb-3">
                        <label class="form-label" for="recipe_id">Menu <span class="text-danger">*</span></label>
                        <select id="recipe_id" name="recipe_id" @class(['form-select', 'is-invalid' => $errors->has('recipe_id')]) required>
                            <option value="">— Pilih menu —</option>
                            <optgroup label="Resep saya">
                                @foreach ($recipes->where('user_id', auth()->id()) as $recipe)
                                    <option value="{{ $recipe->id }}" data-cost="{{ $recipe->estimated_cost }}" data-servings="{{ $recipe->servings }}" @selected(old('recipe_id') == $recipe->id)>{{ $recipe->name }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Resep komunitas">
                                @foreach ($recipes->where('user_id', '!=', auth()->id()) as $recipe)
                                    <option value="{{ $recipe->id }}" data-cost="{{ $recipe->estimated_cost }}" data-servings="{{ $recipe->servings }}" @selected(old('recipe_id') == $recipe->id)>{{ $recipe->name }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                        @error('recipe_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="plan_date">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" id="plan_date" name="plan_date" value="{{ old('plan_date', $weekStart->toDateString()) }}" @class(['form-control', 'is-invalid' => $errors->has('plan_date')]) required>
                            @error('plan_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="meal_type">Waktu makan <span class="text-danger">*</span></label>
                            <select id="meal_type" name="meal_type" @class(['form-select', 'is-invalid' => $errors->has('meal_type')]) required>
                                @foreach ($mealTypes as $key => $label)
                                    <option value="{{ $key }}" @selected(old('meal_type') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('meal_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="servings">Porsi <span class="text-danger">*</span></label>
                            <input type="number" id="servings" name="servings" value="{{ old('servings', 1) }}" min="1" max="50" @class(['form-control', 'is-invalid' => $errors->has('servings')]) required>
                            @error('servings')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Estimasi biaya</label>
                            <div class="form-control bg-primary-soft border-0 fw-bold text-primary" data-estimate>-</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="notes">Catatan</label>
                            <input type="text" id="notes" name="notes" value="{{ old('notes') }}" maxlength="255" @class(['form-control', 'is-invalid' => $errors->has('notes')]) placeholder="Mis. bawa bekal ke kampus">
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary"><i class="bi bi-calendar-check me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
