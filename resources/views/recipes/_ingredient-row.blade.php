<div class="ingredient-row">
    <div class="d-flex flex-wrap flex-md-nowrap gap-2 align-items-start">
        <div class="flex-grow-1" style="flex-basis: 100%; min-width: 0">
            <input type="text" name="ingredients[{{ $index }}][name]" value="{{ $row['name'] ?? '' }}" @class(['form-control form-control-sm', 'is-invalid' => $errors->has("ingredients.$index.name")]) placeholder="Nama bahan, mis. Bawang merah" maxlength="100" aria-label="Nama bahan">
            @error("ingredients.$index.name")<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div style="width: 90px">
            <input type="number" step="0.01" min="0" name="ingredients[{{ $index }}][quantity]" value="{{ $row['quantity'] ?? '' }}" @class(['form-control form-control-sm', 'is-invalid' => $errors->has("ingredients.$index.quantity")]) placeholder="Jml" aria-label="Jumlah">
        </div>
        <div style="width: 100px">
            <input type="text" name="ingredients[{{ $index }}][unit]" value="{{ $row['unit'] ?? '' }}" class="form-control form-control-sm" placeholder="gram" maxlength="20" list="unitOptions" aria-label="Satuan">
        </div>
        <div class="flex-grow-1 flex-md-grow-0" style="width: 140px">
            <input type="number" min="0" step="500" name="ingredients[{{ $index }}][price]" value="{{ $row['price'] ?? '' }}" @class(['form-control form-control-sm', 'is-invalid' => $errors->has("ingredients.$index.price")]) placeholder="0" data-price aria-label="Harga">
        </div>
        <button type="button" class="btn btn-soft btn-sm btn-icon text-danger" data-remove-row aria-label="Hapus bahan"><i class="bi bi-trash3"></i></button>
    </div>
</div>
