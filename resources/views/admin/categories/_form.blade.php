<div class="card-body p-4">
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label" for="name">Nama kategori <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" @class(['form-control', 'is-invalid' => $errors->has('name') || $errors->has('slug')]) maxlength="60" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="color">Warna <span class="text-danger">*</span></label>
            <div class="d-flex gap-2">
                <input type="color" id="color" name="color" value="{{ old('color', $category->color) }}" @class(['form-control form-control-color', 'is-invalid' => $errors->has('color')]) title="Pilih warna">
                <div class="d-flex flex-wrap gap-1 align-items-center">
                    @foreach (['#10b981', '#f97316', '#ef4444', '#0ea5e9', '#8b5cf6', '#f59e0b', '#14b8a6', '#ec4899'] as $preset)
                        <button type="button" class="color-swatch border-0 p-0" style="background: {{ $preset }}" onclick="document.getElementById('color').value='{{ $preset }}'" aria-label="Warna {{ $preset }}"></button>
                    @endforeach
                </div>
            </div>
            @error('color')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label">Ikon <span class="text-danger">*</span></label>
            <div class="row g-2 row-cols-4 row-cols-sm-6">
                @foreach ($icons as $icon => $label)
                    <div class="col icon-option">
                        <input type="radio" name="icon" id="icon-{{ $icon }}" value="{{ $icon }}" @checked(old('icon', $category->icon) === $icon)>
                        <label for="icon-{{ $icon }}" data-bs-toggle="tooltip" title="{{ $label }}"><i class="bi bi-{{ $icon }}"></i></label>
                    </div>
                @endforeach
            </div>
            @error('icon')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="2" maxlength="255" @class(['form-control', 'is-invalid' => $errors->has('description')])>{{ old('description', $category->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="card-footer bg-transparent d-flex justify-content-end gap-2 p-3">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-soft">Batal</a>
    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i> Simpan</button>
</div>
