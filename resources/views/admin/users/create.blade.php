@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('eyebrow', 'Administrator')

@section('content')
    <x-page-header title="Tambah Pengguna" subtitle="Buat akun baru untuk user atau admin.">
        <a href="{{ route('admin.users.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </x-page-header>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('admin.users.store') }}" class="card" novalidate>
                @csrf
                @include('admin.users._form')
            </form>
        </div>
    </div>
@endsection
