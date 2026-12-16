@extends('layouts.app')

@section('title', 'Edit Pengeluaran')
@section('eyebrow', 'Pengeluaran')

@section('content')
    <x-page-header title="Edit Pengeluaran" :subtitle="$expense->title">
        <a href="{{ route('expenses.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </x-page-header>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('expenses.update', $expense) }}" class="card" novalidate>
                @csrf
                @method('PUT')
                @include('expenses._form')
            </form>
        </div>
    </div>
@endsection
