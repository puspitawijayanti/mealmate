@extends('layouts.app')

@section('title', 'Edit Bahan')
@section('eyebrow', 'My Pantry')

@section('content')

<x-page-header
    title="Update persediaan ✨"
    :subtitle="$item->name"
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
            action="{{ route('pantry.update', $item) }}"
            class="card"
        >

            @csrf
            @method('PUT')

            @include('pantry._form')

        </form>

    </div>

</div>

@endsection