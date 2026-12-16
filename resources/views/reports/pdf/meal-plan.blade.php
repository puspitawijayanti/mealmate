@extends('reports.pdf.layout')

@section('title', 'Laporan Rencana Menu & Biaya')
@section('subtitle', 'Periode: '.$from->translatedFormat('d M Y').' – '.$to->translatedFormat('d M Y'))

@section('content')
    <table class="info" style="margin-bottom: 12px">
        <tr>
            <td style="width: 90px" class="muted">Nama</td><td class="bold">: {{ $user->name }}</td>
            <td style="width: 110px" class="muted">Budget bulanan</td><td class="bold">: {{ $user->monthly_budget ? rupiah($user->monthly_budget) : '-' }}</td>
        </tr>
        <tr>
            <td class="muted">Email</td><td>: {{ $user->email }}</td>
            <td class="muted">Jumlah hari</td><td>: {{ $from->diffInDays($to) + 1 }} hari</td>
        </tr>
    </table>

    <table class="summary" style="margin: 0 -4px">
        <tr>
            <td><div class="box"><div class="label">Total menu</div><div class="value">{{ $totals['meals'] }}</div><div class="muted">{{ $totals['done'] }} sudah dimasak</div></div></td>
            <td><div class="box"><div class="label">Estimasi biaya menu</div><div class="value">{{ rupiah($totals['plan_cost']) }}</div><div class="muted">rata-rata {{ rupiah($totals['meals'] ? $totals['plan_cost'] / $totals['meals'] : 0) }}/menu</div></div></td>
            <td><div class="box"><div class="label">Daftar belanja</div><div class="value">{{ rupiah($totals['shopping']) }}</div><div class="muted">{{ rupiah($totals['shopping_bought']) }} sudah dibeli</div></div></td>
            <td><div class="box"><div class="label">Pengeluaran tercatat</div><div class="value" style="color:#c2410c">{{ rupiah($totals['expenses']) }}</div><div class="muted">{{ $expenses->count() }} transaksi</div></div></td>
        </tr>
    </table>

    <h2>A. Rencana Menu</h2>
    @if ($plans->isEmpty())
        <div class="empty">Tidak ada rencana menu pada periode ini.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 24px">No</th>
                    <th style="width: 110px">Tanggal</th>
                    <th style="width: 80px">Waktu Makan</th>
                    <th>Menu</th>
                    <th style="width: 90px">Kategori</th>
                    <th style="width: 40px" class="center">Porsi</th>
                    <th style="width: 60px" class="center">Status</th>
                    <th style="width: 80px" class="right">Estimasi Biaya</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plans as $plan)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>
                        <td>{{ $plan->plan_date->translatedFormat('D, d M Y') }}</td>
                        <td>{{ $plan->meal_type_label }}</td>
                        <td>
                            <span class="bold">{{ $plan->recipe->name }}</span>
                            @if ($plan->notes)<br><span class="muted">{{ $plan->notes }}</span>@endif
                        </td>
                        <td>{{ $plan->recipe->category?->name ?? '-' }}</td>
                        <td class="center">{{ $plan->servings }}</td>
                        <td class="center">
                            @if ($plan->is_done)<span class="pill">Dimasak</span>@else<span class="pill pill-gray">Rencana</span>@endif
                        </td>
                        <td class="right">{{ rupiah($plan->estimated_cost) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="7" class="right">Total Estimasi Biaya Menu</td><td class="right">{{ rupiah($totals['plan_cost']) }}</td></tr>
            </tfoot>
        </table>
    @endif

    <h2>B. Daftar Belanja</h2>
    @if ($shopping->isEmpty())
        <div class="empty">Tidak ada daftar belanja pada periode ini.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 24px">No</th>
                    <th style="width: 100px">Minggu</th>
                    <th>Item</th>
                    <th style="width: 90px" class="right">Jumlah</th>
                    <th style="width: 70px" class="center">Status</th>
                    <th style="width: 80px" class="right">Estimasi Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($shopping as $item)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>
                        <td>{{ $item->week_start->translatedFormat('d M Y') }}</td>
                        <td>{{ $item->name }}</td>
                        <td class="right">{{ qty($item->quantity) }} {{ $item->unit }}</td>
                        <td class="center">@if ($item->is_purchased)<span class="pill">Dibeli</span>@else<span class="pill pill-orange">Belum</span>@endif</td>
                        <td class="right">{{ rupiah($item->estimated_price) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="5" class="right">Total Estimasi Belanja</td><td class="right">{{ rupiah($totals['shopping']) }}</td></tr>
            </tfoot>
        </table>
    @endif

    <h2>C. Pengeluaran</h2>
    @if ($expenses->isEmpty())
        <div class="empty">Tidak ada pengeluaran tercatat pada periode ini.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 24px">No</th>
                    <th style="width: 90px">Tanggal</th>
                    <th>Keterangan</th>
                    <th style="width: 100px">Kategori</th>
                    <th style="width: 90px" class="right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($expenses as $expense)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>
                        <td>{{ $expense->spent_at->translatedFormat('d M Y') }}</td>
                        <td>{{ $expense->title }}@if ($expense->notes)<br><span class="muted">{{ $expense->notes }}</span>@endif</td>
                        <td>{{ $expense->category_label }}</td>
                        <td class="right">{{ rupiah($expense->amount) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="4" class="right">Total Pengeluaran</td><td class="right">{{ rupiah($totals['expenses']) }}</td></tr>
            </tfoot>
        </table>

        @if ($expenseByCategory->isNotEmpty())
            <table class="data" style="width: 55%; margin-top: 10px">
                <thead><tr><th>Rekap per kategori</th><th class="right">Jumlah</th><th class="right">%</th></tr></thead>
                <tbody>
                    @foreach ($expenseByCategory as $row)
                        <tr>
                            <td>{{ $row['label'] }}</td>
                            <td class="right">{{ rupiah($row['total']) }}</td>
                            <td class="right">{{ round($row['total'] / max($totals['expenses'], 1) * 100) }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endif

    <h2>D. Ringkasan</h2>
    @php($diff = $totals['plan_cost'] - $totals['expenses'])
    <table class="data" style="width: 60%">
        <tbody>
            <tr><td>Estimasi biaya rencana menu</td><td class="right bold">{{ rupiah($totals['plan_cost']) }}</td></tr>
            <tr><td>Total pengeluaran aktual</td><td class="right bold">{{ rupiah($totals['expenses']) }}</td></tr>
            <tr>
                <td>Selisih (rencana − aktual)</td>
                <td class="right bold" style="color: {{ $diff >= 0 ? '#047857' : '#be123c' }}">{{ $diff < 0 ? '-' : '' }}{{ rupiah(abs($diff)) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="signature">
        <tr>
            <td style="width: 65%"></td>
            <td class="center">
                {{ now()->translatedFormat('d F Y') }}<br><br><br><br>
                <span class="bold">{{ $user->name }}</span>
            </td>
        </tr>
    </table>
@endsection
