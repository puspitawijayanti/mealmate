@extends('reports.pdf.layout')

@section('title', 'Rekap Pengguna MealMate')
@section('subtitle', 'Filter: '.$role.' · '.$users->count().' pengguna')

@section('content')
    <table class="summary" style="margin: 0 -4px 6px">
        <tr>
            <td><div class="box"><div class="label">Jumlah pengguna</div><div class="value">{{ $users->count() }}</div></div></td>
            <td><div class="box"><div class="label">Total resep</div><div class="value">{{ $users->sum('recipes_count') }}</div></div></td>
            <td><div class="box"><div class="label">Total meal plan</div><div class="value">{{ $users->sum('meal_plans_count') }}</div></div></td>
            <td><div class="box"><div class="label">Total pengeluaran</div><div class="value" style="color:#c2410c">{{ rupiah($users->sum('expenses_sum_amount')) }}</div></div></td>
        </tr>
    </table>

    <h2>Daftar Pengguna</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 24px">No</th>
                <th>Nama</th>
                <th>Email</th>
                <th style="width: 55px" class="center">Role</th>
                <th style="width: 90px">Terdaftar</th>
                <th style="width: 55px" class="center">Resep</th>
                <th style="width: 65px" class="center">Meal Plan</th>
                <th style="width: 90px" class="right">Budget/Bulan</th>
                <th style="width: 95px" class="right">Pengeluaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $u)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td class="bold">{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td class="center"><span class="pill {{ $u->isAdmin() ? 'pill-orange' : '' }}">{{ \App\Models\User::ROLES[$u->role] }}</span></td>
                    <td>{{ $u->created_at->translatedFormat('d M Y') }}</td>
                    <td class="center">{{ $u->recipes_count }}</td>
                    <td class="center">{{ $u->meal_plans_count }}</td>
                    <td class="right">{{ $u->monthly_budget ? rupiah($u->monthly_budget) : '-' }}</td>
                    <td class="right">{{ rupiah($u->expenses_sum_amount ?? 0) }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="center muted">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="right">Total</td>
                <td class="center">{{ $users->sum('recipes_count') }}</td>
                <td class="center">{{ $users->sum('meal_plans_count') }}</td>
                <td></td>
                <td class="right">{{ rupiah($users->sum('expenses_sum_amount')) }}</td>
            </tr>
        </tfoot>
    </table>
@endsection
