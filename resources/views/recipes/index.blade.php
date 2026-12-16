@extends('layouts.app')

@section('title', 'Menu & Resep')
@section('eyebrow', 'Koleksi')

@php
    $tabs = ['mine' => 'Resep Saya', 'community' => 'Komunitas'];
    if (auth()->user()->isAdmin()) {
        $tabs['all'] = 'Semua Resep';
    }
@endphp

@section('content')
    <x-page-header title="Menu & Resep" subtitle="Simpan resep lengkap dengan bahan & estimasi biaya, lalu pakai di meal planner.">
        <a href="{{ route('recipes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Resep</a>
    </x-page-header>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div class="seg">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('recipes.index', ['scope' => $key]) }}" @class(['active' => $scope === $key])>{{ $label }}</a>
            @endforeach
        </div>
        <div class="small text-muted">{{ $recipes->total() }} resep ditemukan</div>
    </div>

    <form method="GET" class="filter-bar mb-4">
        <input type="hidden" name="scope" value="{{ $scope }}">
        <div class="row g-2 align-items-center">
            <div class="col-lg-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama menu atau bahan...">
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <select name="category" class="form-select" data-autosubmit aria-label="Kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <select name="difficulty" class="form-select" data-autosubmit aria-label="Kesulitan">
                    <option value="">Semua level</option>
                    @foreach (\App\Models\Recipe::DIFFICULTIES as $key => $label)
                        <option value="{{ $key }}" @selected(request('difficulty') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <select name="sort" class="form-select" data-autosubmit aria-label="Urutkan">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                    <option value="cheapest" @selected(request('sort') === 'cheapest')>Termurah</option>
                    <option value="fastest" @selected(request('sort') === 'fastest')>Tercepat</option>
                    <option value="name" @selected(request('sort') === 'name')>Nama A-Z</option>
                </select>
            </div>
            <div class="col-6 col-lg-2 d-flex gap-2">
                <button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Filter</button>
                @if (request()->hasAny(['q', 'category', 'difficulty', 'sort']))
                    <a href="{{ route('recipes.index', ['scope' => $scope]) }}" class="btn btn-soft btn-icon" data-bs-toggle="tooltip" title="Reset filter"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </div>
    </form>

    @if ($recipes->isEmpty())
        <div class="card">
            <x-empty-state icon="journal-x" title="Belum ada resep di sini"
                           :text="request()->hasAny(['q', 'category', 'difficulty']) ? 'Coba ubah kata kunci atau filter pencarian.' : 'Tambahkan resep pertamamu dan mulai susun meal plan.'">
                <a href="{{ route('recipes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Resep</a>
            </x-empty-state>
        </div>
    @else
        <div class="row g-4">
            @foreach ($recipes as $recipe)
                <div class="col-sm-6 col-xl-4">
                    <div class="card recipe-card card-hover">
                        <a href="{{ route('recipes.show', $recipe) }}" class="d-block">
                            <x-recipe-thumb :recipe="$recipe">
                                <div class="thumb-badges">
                                    <span class="glass-badge"><i class="bi bi-bar-chart-fill me-1 text-primary"></i>{{ $recipe->difficulty_label }}</span>
                                    @if ($recipe->is_public)
                                        <span class="glass-badge"><i class="bi bi-globe2 me-1"></i>Publik</span>
                                    @else
                                        <span class="glass-badge"><i class="bi bi-lock me-1"></i>Pribadi</span>
                                    @endif
                                </div>
                            </x-recipe-thumb>
                        </a>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                                @if ($recipe->category)
                                    <span class="chip chip-cat" style="--cat: {{ $recipe->category->color }}"><i class="bi bi-{{ $recipe->category->icon }}"></i>{{ $recipe->category->name }}</span>
                                @else
                                    <span class="chip">Tanpa kategori</span>
                                @endif
                                <span class="price-tag">{{ rupiah($recipe->estimated_cost) }}</span>
                            </div>
                            <a href="{{ route('recipes.show', $recipe) }}" class="recipe-title mb-1">{{ $recipe->name }}</a>
                            <p class="text-muted small clamp-2 mb-3">{{ $recipe->description ?: 'Belum ada deskripsi.' }}</p>
                            <div class="recipe-meta mt-auto">
                                <span><i class="bi bi-clock me-1"></i>{{ $recipe->prep_time }} mnt</span>
                                <span><i class="bi bi-people me-1"></i>{{ $recipe->servings }} porsi</span>
                                <span><i class="bi bi-basket me-1"></i>{{ $recipe->ingredients_count }} bahan</span>
                                @if ($recipe->calories)
                                    <span><i class="bi bi-lightning-charge me-1"></i>{{ $recipe->calories }} kkal</span>
                                @endif
                            </div>
                            @if ($scope !== 'mine')
                                <div class="d-flex align-items-center gap-2 mt-3 pt-3 border-top small text-muted">
                                    <span class="avatar avatar-sm">{{ $recipe->user->initials() }}</span> {{ $recipe->user->name }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">{{ $recipes->links() }}</div>
    @endif
@endsection
