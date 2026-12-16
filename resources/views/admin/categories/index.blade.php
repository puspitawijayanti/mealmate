@extends('layouts.app')

@section('title', 'Kategori Menu')
@section('eyebrow', 'Administrator')

@section('content')
    <x-page-header title="Kategori Menu" subtitle="Kategori dipakai pengguna untuk mengelompokkan resep.">
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Kategori</a>
    </x-page-header>

    <form method="GET" class="filter-bar mb-4">
        <div class="row g-2">
            <div class="col-md-6 col-lg-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kategori...">
                    <button class="btn btn-primary">Cari</button>
                </div>
            </div>
        </div>
    </form>

    @if ($categories->isEmpty())
        <div class="card"><x-empty-state icon="tags" title="Kategori tidak ditemukan" /></div>
    @else
        <div class="row g-3 g-lg-4">
            @foreach ($categories as $category)
                <div class="col-sm-6 col-xl-4">
                    <div class="card h-100 card-hover">
                        <div class="card-body d-flex gap-3">
                            <div class="stat-icon" style="--tone: {{ $category->color }}; --tone-soft: color-mix(in srgb, {{ $category->color }} 14%, #fff)">
                                <i class="bi bi-{{ $category->icon }}"></i>
                            </div>
                            <div class="min-w-0 flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <div class="fw-bold">{{ $category->name }}</div>
                                        <div class="small text-muted">{{ $category->recipes_count }} resep · <code class="small">{{ $category->slug }}</code></div>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-icon border-0" data-bs-toggle="dropdown" aria-label="Aksi"><i class="bi bi-three-dots-vertical"></i></button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="{{ route('admin.categories.edit', $category) }}"><i class="bi bi-pencil"></i> Edit</a></li>
                                            <li><a class="dropdown-item" href="{{ route('recipes.index', ['scope' => 'all', 'category' => $category->id]) }}"><i class="bi bi-journal"></i> Lihat resep</a></li>
                                            <li>
                                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Hapus kategori &quot;{{ $category->name }}&quot;? {{ $category->recipes_count }} resep akan menjadi tanpa kategori.">
                                                    @csrf @method('DELETE')
                                                    <button class="dropdown-item text-danger"><i class="bi bi-trash3"></i> Hapus</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <p class="small text-muted mb-0 mt-2 clamp-2">{{ $category->description ?: 'Tanpa deskripsi.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $categories->links() }}</div>
    @endif
@endsection
