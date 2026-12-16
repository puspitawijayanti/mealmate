@extends('layouts.app')

@section('title', 'Edit Rencana Menu')
@section('eyebrow', 'Meal Planner')

@section('content')
    <x-page-header title="Edit Rencana Menu" :subtitle="$plan->recipe->name.' · '.$plan->plan_date->translatedFormat('l, d F Y')">
        <a href="{{ route('meal-plans.index', ['week' => $plan->plan_date->toDateString()]) }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </x-page-header>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('meal-plans.update', $plan) }}" class="card" novalidate>
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label" for="recipe_id">Menu <span class="text-danger">*</span></label>
                        <select id="recipe_id" name="recipe_id" @class(['form-select', 'is-invalid' => $errors->has('recipe_id')]) required>
                            @foreach ($recipes as $recipe)
                                <option value="{{ $recipe->id }}" @selected(old('recipe_id', $plan->recipe_id) == $recipe->id)>
                                    {{ $recipe->name }}{{ $recipe->user_id !== auth()->id() ? ' (komunitas)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('recipe_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="plan_date">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" id="plan_date" name="plan_date" value="{{ old('plan_date', $plan->plan_date->toDateString()) }}" @class(['form-control', 'is-invalid' => $errors->has('plan_date')]) required>
                            @error('plan_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="meal_type">Waktu makan <span class="text-danger">*</span></label>
                            <select id="meal_type" name="meal_type" @class(['form-select', 'is-invalid' => $errors->has('meal_type')]) required>
                                @foreach ($mealTypes as $key => $label)
                                    <option value="{{ $key }}" @selected(old('meal_type', $plan->meal_type) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('meal_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="servings">Porsi <span class="text-danger">*</span></label>
                            <input type="number" id="servings" name="servings" value="{{ old('servings', $plan->servings) }}" min="1" max="50" @class(['form-control', 'is-invalid' => $errors->has('servings')]) required>
                            @error('servings')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="notes">Catatan</label>
                            <input type="text" id="notes" name="notes" value="{{ old('notes', $plan->notes) }}" maxlength="255" @class(['form-control', 'is-invalid' => $errors->has('notes')])>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_done" value="1" id="is_done" @checked(old('is_done', $plan->is_done))>
                        <label class="form-check-label" for="is_done">Sudah dimasak</label>
                    </div>
                </div>
                <div class="card-footer bg-transparent d-flex justify-content-end gap-2 p-3">
                    <a href="{{ route('meal-plans.index', ['week' => $plan->plan_date->toDateString()]) }}" class="btn btn-soft">Batal</a>
                    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
