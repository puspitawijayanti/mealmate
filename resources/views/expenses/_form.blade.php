<div class="card-body p-4">
    <div class="mb-3">
        <label class="form-label" for="title">Keterangan <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $expense->title) }}" @class(['form-control', 'is-invalid' => $errors->has('title')]) placeholder="Mis. Belanja sayur di pasar" maxlength="120" required autofocus>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori <span class="text-danger">*</span></label>
        <div class="row g-2">
            @foreach ($categories as $key => $label)
                <div class="col-6 col-md-3">
                    <input type="radio" class="btn-check" name="category" id="cat-{{ $key }}" value="{{ $key }}" @checked(old('category', $expense->category) === $key)>
                    <label class="btn btn-soft w-100 py-3 d-flex flex-column align-items-center gap-1" for="cat-{{ $key }}" style="--cat: {{ \App\Models\Expense::CATEGORY_COLORS[$key] }}">
                        <span class="legend-dot m-0" style="background: var(--cat); width: 14px; height: 14px; border-radius: 50%"></span>
                        <span class="small">{{ $label }}</span>
                    </label>
                </div>
            @endforeach
        </div>
        @error('category')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-sm-6">
            <label class="form-label" for="amount">Nominal <span class="text-danger">*</span></label>
            <div class="input-group has-validation">
                <span class="input-group-text">Rp</span>
                <input type="number" id="amount" name="amount" value="{{ old('amount', $expense->amount) }}" @class(['form-control', 'is-invalid' => $errors->has('amount')]) min="100" step="500" placeholder="25000" required>
                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="col-sm-6">
            <label class="form-label" for="spent_at">Tanggal <span class="text-danger">*</span></label>
            <input type="date" id="spent_at" name="spent_at" value="{{ old('spent_at', $expense->spent_at?->toDateString()) }}" max="{{ now()->toDateString() }}" @class(['form-control', 'is-invalid' => $errors->has('spent_at')]) required>
            @error('spent_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div>
        <label class="form-label" for="notes">Catatan</label>
        <input type="text" id="notes" name="notes" value="{{ old('notes', $expense->notes) }}" @class(['form-control', 'is-invalid' => $errors->has('notes')]) maxlength="255" placeholder="Opsional">
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="card-footer bg-transparent d-flex justify-content-end gap-2 p-3">
    <a href="{{ route('expenses.index') }}" class="btn btn-soft">Batal</a>
    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i> Simpan</button>
</div>
