@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('eyebrow', 'Administrator')

@section('content')
    <x-page-header title="Tambah Kategori" subtitle="Beri nama, warna, dan ikon yang mudah dikenali.">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </x-page-header>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('admin.categories.store') }}" class="card" novalidate>
                @csrf
                @include('admin.categories._form')
            </form>
        </div>
    </div>
@endsection
