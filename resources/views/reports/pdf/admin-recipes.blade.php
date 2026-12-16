@extends('reports.pdf.layout')

@section('title', 'Katalog Menu & Resep')
@section('subtitle', 'Kategori: '.$category.' · '.$recipes->count().' resep')

@section('content')
    <table class="summary" style="margin: 0 -4px 6px">
        <tr>
            <td><div class="box"><div class="label">Jumlah resep</div><div class="value">{{ $recipes->count() }}</div></div></td>
            <td><div class="box"><div class="label">Resep publik</div><div class="value">{{ $recipes->where('is_public', true)->count() }}</div></div></td>
            <td><div class="box"><div class="label">Rata-rata biaya</div><div class="value">{{ rupiah($recipes->avg('estimated_cost')) }}</div></div></td>
            <td><div class="box"><div class="label">Rata-rata waktu masak</div><div class="value">{{ round($recipes->avg('prep_time') ?? 0) }} menit</div></div></td>
        </tr>
    </table>

    <h2>Daftar Resep</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 24px">No</th>
                <th>Nama Menu</th>
                <th style="width: 95px">Kategori</th>
                <th style="width: 110px">Pembuat</th>
                <th style="width: 55px" class="center">Waktu</th>
                <th style="width: 45px" class="center">Porsi</th>
                <th style="width: 55px" class="center">Kalori</th>
                <th style="width: 50px" class="center">Bahan</th>
                <th style="width: 60px" class="center">Dipakai</th>
                <th style="width: 55px" class="center">Status</th>
                <th style="width: 80px" class="right">Estimasi Biaya</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recipes as $recipe)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td><span class="bold">{{ $recipe->name }}</span><br><span class="muted">{{ \Illuminate\Support\Str::limit($recipe->description, 80) }}</span></td>
                    <td>{{ $recipe->category?->name ?? '-' }}</td>
                    <td>{{ $recipe->user->name }}</td>
                    <td class="center">{{ $recipe->prep_time }} mnt</td>
                    <td class="center">{{ $recipe->servings }}</td>
                    <td class="center">{{ $recipe->calories ?? '-' }}</td>
                    <td class="center">{{ $recipe->ingredients_count }}</td>
                    <td class="center">{{ $recipe->meal_plans_count }}×</td>
                    <td class="center"><span class="pill {{ $recipe->is_public ? '' : 'pill-gray' }}">{{ $recipe->is_public ? 'Publik' : 'Pribadi' }}</span></td>
                    <td class="right">{{ rupiah($recipe->estimated_cost) }}</td>
                </tr>
            @empty
                <tr><td colspan="11" class="center muted">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
