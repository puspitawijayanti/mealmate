<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body class="bg-white">
<div class="auth-wrap">
    <section class="auth-visual">
        <span class="blob" style="width:420px;height:420px;right:-160px;top:-140px"></span>
        <span class="blob" style="width:260px;height:260px;left:-90px;bottom:-90px"></span>

        <a href="{{ route('home') }}" class="brand text-white position-relative">
            <span class="brand-logo" style="background:rgba(255,255,255,.18)"><i class="bi bi-egg-fried"></i></span>
            <span class="brand-name">Meal<span style="color:#fde68a">Mate</span></span>
        </a>

        <div class="position-relative" style="max-width:480px">
            <div class="d-flex gap-2 mb-4">
                <span class="food-emoji">🍳</span><span class="food-emoji">🥗</span><span class="food-emoji">🍜</span><span class="food-emoji">🧋</span>
            </div>
            <h1 class="display-6 fw-bold mb-3" style="letter-spacing:-.03em">Masak lebih teratur, belanja lebih hemat.</h1>
            <p class="opacity-75 mb-4">Susun menu seminggu, dapatkan daftar belanja otomatis dari resepmu, dan pantau pengeluaran makan dalam satu tempat.</p>

            <div class="row g-3">
                <div class="col-6">
                    <div class="float-card">
                        <i class="bi bi-calendar-week fs-4"></i>
                        <div class="fw-semibold mt-2">Meal planner</div>
                        <div class="small opacity-75">Senin sampai Minggu</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="float-card">
                        <i class="bi bi-cart-check fs-4"></i>
                        <div class="fw-semibold mt-2">Belanja otomatis</div>
                        <div class="small opacity-75">Dari bahan resep</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="small opacity-75 position-relative">&copy; {{ date('Y') }} MealMate · Final Project PBKK</div>
    </section>

    <section class="auth-form">
        <div class="inner">
            <a href="{{ route('home') }}" class="brand d-lg-none mb-4">
                <span class="brand-logo"><i class="bi bi-egg-fried"></i></span>
                <span class="brand-name">Meal<span>Mate</span></span>
            </a>
            @yield('content')
        </div>
    </section>
</div>

@include('layouts.partials.flash')
@include('layouts.partials.scripts')
</body>
</html>
