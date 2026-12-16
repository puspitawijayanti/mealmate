@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('eyebrow', 'Administrator')

@section('content')
    <x-page-header title="Kelola Pengguna" subtitle="Tambah, ubah role, dan pantau aktivitas pengguna.">
        <a href="{{ route('admin.reports.users', request()->only('role')) }}" target="_blank" class="btn btn-soft"><i class="bi bi-file-earmark-pdf me-1"></i> PDF</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i> Tambah Pengguna</a>
    </x-page-header>

    <form method="GET" class="filter-bar mb-4">
        <div class="row g-2">
            <div class="col-md-6 col-lg-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email...">
                </div>
            </div>
            <div class="col-8 col-md-4 col-lg-3">
                <select name="role" class="form-select" data-autosubmit aria-label="Role">
                    <option value="">Semua role</option>
                    @foreach ($roles as $key => $label)
                        <option value="{{ $key }}" @selected(request('role') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i></button>
                @if (request()->hasAny(['q', 'role']))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-soft btn-icon"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th class="text-center">Resep</th>
                        <th class="text-center">Meal Plan</th>
                        <th class="text-end">Pengeluaran</th>
                        <th>Terdaftar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td style="min-width: 220px">
                                <div class="d-flex align-items-center gap-3">
                                    <span @class(['avatar', 'is-admin' => $user->isAdmin()])>{{ $user->initials() }}</span>
                                    <div class="min-w-0">
                                        <div class="fw-semibold">{{ $user->name }} @if ($user->is(auth()->user()))<span class="badge badge-soft-secondary ms-1">Kamu</span>@endif</div>
                                        <div class="small text-muted">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge {{ $user->isAdmin() ? 'badge-soft-violet' : 'badge-soft-success' }}">{{ $roles[$user->role] }}</span></td>
                            <td class="text-center">{{ $user->recipes_count }}</td>
                            <td class="text-center">{{ $user->meal_plans_count }}</td>
                            <td class="text-end text-nowrap">{{ rupiah($user->expenses_sum_amount ?? 0) }}</td>
                            <td class="text-nowrap small text-muted">{{ $user->created_at->translatedFormat('d M Y') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-soft btn-sm btn-icon" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                @unless ($user->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline" data-confirm="Hapus {{ $user->name }}? Semua resep, meal plan, dan pengeluarannya ikut terhapus.">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-soft btn-sm btn-icon text-danger" data-bs-toggle="tooltip" title="Hapus"><i class="bi bi-trash3"></i></button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><x-empty-state icon="people" title="Pengguna tidak ditemukan" class="py-4" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer bg-transparent p-3">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
