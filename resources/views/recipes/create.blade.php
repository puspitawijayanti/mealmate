@extends('layouts.app')

@section('title', 'Tambah Resep')
@section('eyebrow', 'Menu & Resep')

@section('content')
    <x-page-header title="Tambah Resep Baru" subtitle="Lengkapi bahan dan harganya agar estimasi biaya & daftar belanja akurat.">
        <a href="{{ route('recipes.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </x-page-header>

    <form method="POST" action="{{ route('recipes.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('recipes._form')
    </form>
@endsection
