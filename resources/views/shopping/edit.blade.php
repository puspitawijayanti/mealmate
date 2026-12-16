@extends('layouts.app')

@section('title', 'Edit Item Belanja')
@section('eyebrow', 'Daftar Belanja')

@section('content')
    <x-page-header title="Edit Item Belanja" :subtitle="'Minggu '.$item->week_start->translatedFormat('d M Y')">
        <a href="{{ route('shopping.index', ['week' => $item->week_start->toDateString()]) }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </x-page-header>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <form method="POST" action="{{ route('shopping.update', $item) }}" class="card" novalidate>
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama item <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}" @class(['form-control', 'is-invalid' => $errors->has('name')]) maxlength="100" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label" for="quantity">Jumlah</label>
                            <input type="number" step="0.01" min="0" id="quantity" name="quantity" value="{{ old('quantity', $item->quantity) }}" @class(['form-control', 'is-invalid' => $errors->has('quantity')])>
                            @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="unit">Satuan</label>
                            <input type="text" id="unit" name="unit" value="{{ old('unit', $item->unit) }}" @class(['form-control', 'is-invalid' => $errors->has('unit')]) maxlength="20">
                            @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="estimated_price">Estimasi harga</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">Rp</span>
                            <input type="number" min="0" step="500" id="estimated_price" name="estimated_price" value="{{ old('estimated_price', $item->estimated_price) }}" @class(['form-control', 'is-invalid' => $errors->has('estimated_price')])>
                            @error('estimated_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="note">Catatan</label>
                        <input type="text" id="note" name="note" value="{{ old('note', $item->note) }}" class="form-control" maxlength="255">
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_purchased" value="1" id="is_purchased" @checked(old('is_purchased', $item->is_purchased))>
                        <label class="form-check-label" for="is_purchased">Sudah dibeli</label>
                    </div>
                </div>
                <div class="card-footer bg-transparent d-flex justify-content-end gap-2 p-3">
                    <a href="{{ route('shopping.index', ['week' => $item->week_start->toDateString()]) }}" class="btn btn-soft">Batal</a>
                    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
