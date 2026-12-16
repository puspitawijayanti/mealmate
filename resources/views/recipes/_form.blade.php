@php
    $ingredientRows = old('ingredients', $recipe->exists
        ? $recipe->ingredients->map(fn ($i) => ['name' => $i->name, 'quantity' => $i->quantity !== null ? (float) $i->quantity : null, 'unit' => $i->unit, 'price' => $i->price])->all()
        : []);
@endphp

@if ($errors->any())
    <div class="alert alert-danger d-flex gap-2 rounded-4 border-0 mb-4">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div>Ada {{ $errors->count() }} isian yang perlu diperbaiki. Periksa kembali form di bawah.</div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header"><h6 class="card-title"><i class="bi bi-info-circle text-primary me-1"></i> Informasi menu</h6></div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="name" class="form-label">Nama menu <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $recipe->name) }}" @class(['form-control', 'is-invalid' => $errors->has('name')]) placeholder="Contoh: Nasi Goreng Kampung" required maxlength="120">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi singkat</label>
                    <textarea id="description" name="description" rows="2" @class(['form-control', 'is-invalid' => $errors->has('description')]) maxlength="500" placeholder="Cerita singkat tentang menu ini...">{{ old('description', $recipe->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select id="category_id" name="category_id" @class(['form-select', 'is-invalid' => $errors->has('category_id')])>
                            <option value="">— Pilih kategori —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $recipe->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Tingkat kesulitan <span class="text-danger">*</span></label>
                        <div class="seg w-100 d-flex">
                            @foreach (\App\Models\Recipe::DIFFICULTIES as $key => $label)
                                <input type="radio" class="btn-check" name="difficulty" id="diff-{{ $key }}" value="{{ $key }}" @checked(old('difficulty', $recipe->difficulty) === $key)>
                                <label class="btn btn-sm flex-fill border-0" for="diff-{{ $key }}">{{ $label }}</label>
                            @endforeach
                        </div>
                        @error('difficulty')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-4">
                        <label for="prep_time" class="form-label">Waktu <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="number" id="prep_time" name="prep_time" value="{{ old('prep_time', $recipe->prep_time) }}" @class(['form-control', 'is-invalid' => $errors->has('prep_time')]) min="1" max="1440" required>
                            <span class="input-group-text">mnt</span>
                            @error('prep_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-4">
                        <label for="servings" class="form-label">Porsi <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="number" id="servings" name="servings" value="{{ old('servings', $recipe->servings) }}" @class(['form-control', 'is-invalid' => $errors->has('servings')]) min="1" max="50" required>
                            <span class="input-group-text"><i class="bi bi-people"></i></span>
                            @error('servings')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-4">
                        <label for="calories" class="form-label">Kalori</label>
                        <div class="input-group has-validation">
                            <input type="number" id="calories" name="calories" value="{{ old('calories', $recipe->calories) }}" @class(['form-control', 'is-invalid' => $errors->has('calories')]) min="0" max="10000" placeholder="-">
                            <span class="input-group-text">kkal</span>
                            @error('calories')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="card-title"><i class="bi bi-basket text-primary me-1"></i> Bahan-bahan <span class="text-danger">*</span></h6>
                    <div class="small text-muted">Harga dipakai untuk menghitung estimasi biaya & daftar belanja.</div>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm" id="addIngredient"><i class="bi bi-plus-lg me-1"></i> Tambah bahan</button>
            </div>
            <div class="card-body">
                @error('ingredients')<div class="alert alert-danger py-2 small rounded-3">{{ $message }}</div>@enderror

                <div class="d-none d-md-flex gap-2 px-2 mb-2 small-caps">
                    <div style="flex: 1 1 40%">Nama bahan</div>
                    <div style="width: 90px">Jumlah</div>
                    <div style="width: 100px">Satuan</div>
                    <div style="width: 140px">Harga (Rp)</div>
                    <div style="width: 36px"></div>
                </div>

                <div id="ingredientList">
                    @foreach ($ingredientRows as $i => $row)
                        @include('recipes._ingredient-row', ['index' => $i, 'row' => $row])
                    @endforeach
                </div>

                <datalist id="unitOptions">
                    @foreach (['gram', 'kg', 'ml', 'liter', 'butir', 'buah', 'siung', 'batang', 'ikat', 'lembar', 'sdm', 'sdt', 'bungkus', 'porsi', 'secukupnya'] as $unit)
                        <option value="{{ $unit }}">
                    @endforeach
                </datalist>

                <template id="ingredientTemplate">
                    @include('recipes._ingredient-row', ['index' => '__INDEX__', 'row' => []])
                </template>

                <div class="d-flex flex-wrap justify-content-end gap-4 mt-3 pt-3 border-top">
                    <div class="text-end">
                        <div class="small text-muted">Per porsi</div>
                        <div class="fw-bold" id="perServing">Rp0</div>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Total estimasi biaya</div>
                        <div class="fs-5 price-tag" id="ingredientTotal">Rp0</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="card-title"><i class="bi bi-list-ol text-primary me-1"></i> Langkah memasak</h6>
                <div class="small text-muted">Tulis satu langkah per baris.</div>
            </div>
            <div class="card-body">
                <textarea name="instructions" rows="7" @class(['form-control', 'is-invalid' => $errors->has('instructions')]) placeholder="Panaskan minyak di wajan.&#10;Tumis bawang hingga harum.&#10;Masukkan nasi dan bumbu, aduk rata.">{{ old('instructions', $recipe->instructions) }}</textarea>
                @error('instructions')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header"><h6 class="card-title"><i class="bi bi-image text-primary me-1"></i> Foto menu</h6></div>
            <div class="card-body">
                <label for="imageInput" class="image-drop d-block mb-2">
                    <div id="imagePreview">
                        @if ($recipe->image_url)
                            <img src="{{ $recipe->image_url }}" alt="{{ $recipe->name }}">
                        @else
                            <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>
                            <div class="fw-semibold mt-1">Klik untuk unggah foto</div>
                            <div class="small text-muted">JPG, PNG, WEBP · maks 2 MB</div>
                        @endif
                    </div>
                </label>
                <input type="file" id="imageInput" name="image" accept="image/jpeg,image/png,image/webp" @class(['form-control form-control-sm', 'is-invalid' => $errors->has('image')])>
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if ($recipe->image)
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeImage">
                        <label class="form-check-label small" for="removeImage">Hapus foto saat ini</label>
                    </div>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="form-check form-switch d-flex gap-3 align-items-start ps-0">
                    <input class="form-check-input ms-0 flex-shrink-0" type="checkbox" role="switch" name="is_public" value="1" id="is_public" @checked(old('is_public', $recipe->is_public))>
                    <label class="form-check-label" for="is_public">
                        <span class="fw-semibold d-block">Bagikan ke komunitas</span>
                        <span class="small text-muted">Pengguna lain bisa melihat dan memakai resep ini di meal planner mereka.</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2 position-sticky" style="top: 90px">
            <button class="btn btn-primary btn-lg"><i class="bi bi-check2-circle me-1"></i> {{ $recipe->exists ? 'Simpan Perubahan' : 'Simpan Resep' }}</button>
            <a href="{{ $recipe->exists ? route('recipes.show', $recipe) : route('recipes.index') }}" class="btn btn-soft">Batal</a>
        </div>
    </div>
</div>
