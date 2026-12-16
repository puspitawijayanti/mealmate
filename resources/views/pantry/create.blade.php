@extends('layouts.app')

@section('title', 'Tambah Bahan')
@section('eyebrow', 'My Pantry')

@section('content')

<x-page-header
    title="Tambah bahan baru 🥑"
    subtitle="Catat bahan yang tersedia di dapurmu."
>
    <a href="{{ route('pantry.index') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>
</x-page-header>

<div class="row justify-content-center">

    <div class="col-lg-8 col-xl-7">

        <form
            method="POST"
            action="{{ route('pantry.store') }}"
            class="card"
        >

            @csrf

            @include('pantry._form')

        </form>

    </div>

</div>

@endsection