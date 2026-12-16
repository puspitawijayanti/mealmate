<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body style="background:#fbfcfb">
<div class="position-relative overflow-hidden">
    <nav class="landing-nav">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-logo"><i class="bi bi-egg-fried"></i></span>
                <span class="brand-name">Meal<span>Mate</span></span>
            </a>
            <div class="d-flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Buka Dashboard <i class="bi bi-arrow-right ms-1"></i></a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-soft">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary d-none d-sm-inline-block">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="landing-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="eyebrow mb-4"><span class="dot">Baru</span> Food &amp; Meal Planner untuk mahasiswa</span>
                    <h1 class="display-hero mb-4">Rencanakan makan seminggu, <span class="text-gradient">belanja tanpa boros.</span></h1>
                    <p class="lead text-muted mb-4" style="max-width:520px">
                        MealMate membantu kamu menyimpan resep favorit, menyusun menu mingguan, membuat daftar belanja otomatis, dan mencatat pengeluaran makan, semuanya bisa dicetak jadi laporan PDF.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Mulai Sekarang <i class="bi bi-arrow-right ms-1"></i></a>
                        <a href="{{ route('login') }}" class="btn btn-soft btn-lg"><i class="bi bi-play-circle me-1"></i> Coba akun demo</a>
                    </div>
                    <div class="d-flex flex-wrap gap-4 text-muted small">
                        <span><i class="bi bi-check-circle-fill text-primary me-1"></i>Resep &amp; bahan</span>
                        <span><i class="bi bi-check-circle-fill text-primary me-1"></i>Planner 7 hari</span>
                        <span><i class="bi bi-check-circle-fill text-primary me-1"></i>Laporan PDF</span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mock-window">
                        <div class="mock-bar"><span></span><span></span><span></span></div>
                        <div class="p-3 p-md-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <div class="small-caps">Meal planner</div>
                                    <div class="fw-bold">Minggu ini</div>
                                </div>
                                <span class="chip chip-cat"><i class="bi bi-wallet2"></i> Rp186.500</span>
                            </div>
                            <div class="row g-2">
                                @foreach ([
                                    ['Sen', 'Oatmeal Pisang', 'Ayam Geprek', '#f59e0b', '#ef4444'],
                                    ['Sel', 'Nasi Goreng', 'Sayur Asem', '#ef4444', '#14b8a6'],
                                    ['Rab', 'Roti Telur', 'Soto Ayam', '#f59e0b', '#0ea5e9'],
                                ] as [$day, $a, $b, $ca, $cb])
                                    <div class="col-4">
                                        <div class="border rounded-4 p-2 h-100">
                                            <div class="fw-bold small mb-1">{{ $day }}</div>
                                            <div class="meal-item mt-1" style="--cat: {{ $ca }}"><span class="meal-name text-truncate" style="font-size:.72rem">{{ $a }}</span></div>
                                            <div class="meal-item" style="--cat: {{ $cb }}"><span class="meal-name text-truncate" style="font-size:.72rem">{{ $b }}</span></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="row g-2 mt-1">
                                <div class="col-sm-7">
                                    <div class="border rounded-4 p-3 h-100">
                                        <div class="small-caps mb-2">Daftar belanja</div>
                                        @foreach (['Dada ayam 500 g' => true, 'Kangkung 2 ikat' => true, 'Telur 10 butir' => false, 'Cabai rawit 100 g' => false] as $item => $done)
                                            <div class="d-flex align-items-center gap-2 small py-1 {{ $done ? 'text-muted text-decoration-line-through' : '' }}">
                                                <i class="bi {{ $done ? 'bi-check-square-fill text-primary' : 'bi-square' }}"></i>{{ $item }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <div class="rounded-4 p-3 h-100 text-white" style="background:linear-gradient(145deg,#064e3b,#10b981)">
                                        <div class="small opacity-75">Pengeluaran bulan ini</div>
                                        <div class="fs-4 fw-bold">Rp742rb</div>
                                        <div class="progress my-2" style="height:6px;background:rgba(255,255,255,.2)"><div class="progress-bar" style="width:62%;background:#fde68a"></div></div>
                                        <div class="small opacity-75">62% dari budget</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="text-center mb-5">
                <div class="small-caps text-primary mb-2">Fitur utama</div>
                <h2 class="fw-bold">Semua yang kamu perlukan untuk urusan makan</h2>
            </div>
            <div class="row g-4">
                @foreach ([
                    ['journal-bookmark', 'Menu & Resep', 'Simpan resep lengkap dengan bahan, harga, kalori, dan langkah memasak. Bagikan ke komunitas.', 'tone-green'],
                    ['calendar-week', 'Meal Planner Mingguan', 'Susun sarapan, makan siang, makan malam, dan camilan selama 7 hari ke depan.', 'tone-orange'],
                    ['cart-check', 'Daftar Belanja Otomatis', 'Bahan dari semua menu digabung otomatis sesuai porsi. Centang saat sudah dibeli.', 'tone-violet'],
                    ['file-earmark-pdf', 'Laporan PDF', 'Cetak rencana menu, estimasi biaya, dan rekap pengeluaran per minggu atau bulan.', 'tone-sky'],
                ] as [$icon, $title, $text, $tone])
                    <div class="col-sm-6 col-lg-3">
                        <div class="card card-hover h-100 {{ $tone }}">
                            <div class="card-body p-4">
                                <div class="feature-icon mb-3"><i class="bi bi-{{ $icon }}"></i></div>
                                <h5 class="fw-bold">{{ $title }}</h5>
                                <p class="text-muted small mb-0">{{ $text }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="border-top py-4">
        <div class="container d-flex flex-wrap justify-content-between gap-2 small text-muted">
            <span>&copy; {{ date('Y') }} MealMate · Final Project Pemrograman Berbasis Kerangka Kerja</span>
            <span>Laravel · MySQL · Bootstrap 5</span>
        </div>
    </footer>
</div>
@include('layouts.partials.scripts')
</body>
</html>
