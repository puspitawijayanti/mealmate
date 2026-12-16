@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h2 class="fw-bold mb-1">Selamat datang kembali 👋</h2>
    <p class="text-muted mb-4">Masuk untuk melanjutkan rencana menu mingguanmu.</p>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" id="email" name="email" value="{{ old('email') }}" @class(['form-control', 'is-invalid' => $errors->has('email')]) placeholder="nama@email.com" required autofocus autocomplete="username">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" id="password" name="password" @class(['form-control', 'is-invalid' => $errors->has('password')]) placeholder="••••••••" required autocomplete="current-password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-primary btn-lg w-100">Masuk <i class="bi bi-arrow-right ms-1"></i></button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar gratis</a></p>

    <div class="card mt-4 bg-primary-soft border-0 shadow-none">
        <div class="card-body py-3">
            <div class="small-caps mb-2"><i class="bi bi-info-circle me-1"></i>Akun demo</div>
            <div class="d-flex flex-column gap-1 small">
                <div class="d-flex justify-content-between"><span><span class="badge badge-soft-violet me-1">Admin</span> admin@mealmate.test</span><code>password</code></div>
                <div class="d-flex justify-content-between"><span><span class="badge badge-soft-success me-1">User</span> user@mealmate.test</span><code>password</code></div>
            </div>
        </div>
    </div>
@endsection
