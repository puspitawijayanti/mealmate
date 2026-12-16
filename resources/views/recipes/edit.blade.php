@extends('layouts.app')

@section('title', 'Edit Resep')
@section('eyebrow', 'Menu & Resep')

@section('content')
    <x-page-header :title="'Edit: '.$recipe->name" subtitle="Perubahan bahan akan langsung memperbarui estimasi biaya menu.">
        <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </x-page-header>

    <form method="POST" action="{{ route('recipes.update', $recipe) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('recipes._form')
    </form>
@endsection
