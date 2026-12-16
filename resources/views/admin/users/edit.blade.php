@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('eyebrow', 'Administrator')

@section('content')
    <x-page-header :title="'Edit: '.$user->name" :subtitle="'Terdaftar sejak '.$user->created_at->translatedFormat('d F Y')">
        <a href="{{ route('admin.users.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </x-page-header>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="card" novalidate>
                @csrf
                @method('PUT')
                @include('admin.users._form')
            </form>
        </div>
    </div>
@endsection
