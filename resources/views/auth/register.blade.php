@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <h2 class="fw-bold mb-1">Buat akun MealMate 🥗</h2>
    <p class="text-muted mb-4">Gratis. Mulai rencanakan menu & atur budget makanmu.</p>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" @class(['form-control', 'is-invalid' => $errors->has('name')]) placeholder="Nama kamu" required autofocus>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" @class(['form-control', 'is-invalid' => $errors->has('email')]) placeholder="nama@email.com" required autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" @class(['form-control', 'is-invalid' => $errors->has('password')]) placeholder="Min. 8 karakter" required autocomplete="new-password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6">
                <label for="password_confirmation" class="form-label">Ulangi password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ketik ulang" required autocomplete="new-password">
            </div>
        </div>
        <button class="btn btn-primary btn-lg w-100">Daftar sekarang <i class="bi bi-arrow-right ms-1"></i></button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk</a></p>
@endsection
