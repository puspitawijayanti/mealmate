@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('eyebrow', 'Administrator')

@section('content')
    <x-page-header :title="'Edit: '.$category->name" subtitle="Perubahan langsung terlihat di semua resep dengan kategori ini.">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </x-page-header>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="card" novalidate>
                @csrf
                @method('PUT')
                @include('admin.categories._form')
            </form>
        </div>
    </div>
@endsection
