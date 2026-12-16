@extends('layouts.app')

@section('title', 'Catat Pengeluaran')
@section('eyebrow', 'Pengeluaran')

@section('content')
    <x-page-header title="Catat Pengeluaran" subtitle="Setiap rupiah yang tercatat akan masuk ke dashboard dan laporan PDF.">
        <a href="{{ route('expenses.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </x-page-header>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('expenses.store') }}" class="card" novalidate>
                @csrf
                @include('expenses._form')
            </form>
        </div>
    </div>
@endsection
