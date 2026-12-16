@extends('layouts.app')

@section('title', 'Profil Saya')
@section('eyebrow', 'Akun')

@section('content')
    <x-page-header title="Profil & Budget" subtitle="Atur data akun dan budget makan bulananmu." />

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card text-center">
                <div class="card-body p-4">
                    <span @class(['avatar avatar-lg mb-3', 'is-admin' => $user->isAdmin()])>{{ $user->initials() }}</span>
                    <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
                    <div class="text-muted small mb-2">{{ $user->email }}</div>
                    <span class="badge {{ $user->isAdmin() ? 'badge-soft-violet' : 'badge-soft-success' }}">{{ \App\Models\User::ROLES[$user->role] }}</span>
                    <hr>
                    <div class="row text-center g-0">
                        <div class="col"><div class="fw-bold fs-5">{{ $user->recipes()->count() }}</div><div class="small text-muted">Resep</div></div>
                        <div class="col border-start"><div class="fw-bold fs-5">{{ $user->mealPlans()->count() }}</div><div class="small text-muted">Meal plan</div></div>
                        <div class="col border-start"><div class="fw-bold fs-5">{{ $user->expenses()->count() }}</div><div class="small text-muted">Transaksi</div></div>
                    </div>
                    <div class="small text-muted mt-3">Bergabung {{ $user->created_at->translatedFormat('d F Y') }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <form method="POST" action="{{ route('profile.update') }}" class="card mb-4" novalidate>
                @csrf
                @method('PUT')
                <div class="card-header"><h6 class="card-title"><i class="bi bi-person text-primary me-1"></i> Data akun</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Nama</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" @class(['form-control', 'is-invalid' => $errors->has('name')]) required maxlength="100">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" @class(['form-control', 'is-invalid' => $errors->has('email')]) required maxlength="150">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="monthly_budget">Budget makan bulanan</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text">Rp</span>
                                <input type="number" id="monthly_budget" name="monthly_budget" value="{{ old('monthly_budget', $user->monthly_budget) }}" @class(['form-control', 'is-invalid' => $errors->has('monthly_budget')]) min="0" step="50000" placeholder="1500000">
                                @error('monthly_budget')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-text">Dipakai untuk progres budget di dashboard.</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent text-end p-3">
                    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i> Simpan Profil</button>
                </div>
            </form>

            <form method="POST" action="{{ route('profile.password') }}" class="card" novalidate>
                @csrf
                @method('PUT')
                <div class="card-header"><h6 class="card-title"><i class="bi bi-shield-lock text-primary me-1"></i> Ganti password</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="current_password">Password saat ini</label>
                            <input type="password" id="current_password" name="current_password" @class(['form-control', 'is-invalid' => $errors->password->has('current_password')]) autocomplete="current-password">
                            @error('current_password', 'password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="new_password">Password baru</label>
                            <input type="password" id="new_password" name="password" @class(['form-control', 'is-invalid' => $errors->password->has('password')]) autocomplete="new-password">
                            @error('password', 'password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="password_confirmation">Ulangi password baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password">
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent text-end p-3">
                    <button class="btn btn-soft"><i class="bi bi-key me-1"></i> Ganti Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection
