<div class="card-body p-4">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="name">Nama <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" @class(['form-control', 'is-invalid' => $errors->has('name')]) maxlength="100" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" @class(['form-control', 'is-invalid' => $errors->has('email')]) maxlength="150" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Role <span class="text-danger">*</span></label>
            <div class="row g-2">
                @foreach ($roles as $key => $label)
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="role" id="role-{{ $key }}" value="{{ $key }}" @checked(old('role', $user->role) === $key)>
                        <label class="btn btn-soft w-100" for="role-{{ $key }}">
                            <i class="bi bi-{{ $key === 'admin' ? 'shield-lock' : 'person' }} me-1"></i> {{ $label }}
                        </label>
                    </div>
                @endforeach
            </div>
            @error('role')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="monthly_budget">Budget makan bulanan</label>
            <div class="input-group has-validation">
                <span class="input-group-text">Rp</span>
                <input type="number" id="monthly_budget" name="monthly_budget" value="{{ old('monthly_budget', $user->monthly_budget) }}" @class(['form-control', 'is-invalid' => $errors->has('monthly_budget')]) min="0" step="50000">
                @error('monthly_budget')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="col-12"><hr class="my-1"></div>
        <div class="col-md-6">
            <label class="form-label" for="password">Password @unless ($user->exists)<span class="text-danger">*</span>@endunless</label>
            <input type="password" id="password" name="password" @class(['form-control', 'is-invalid' => $errors->has('password')]) autocomplete="new-password" @unless ($user->exists) required @endunless>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($user->exists)
                <div class="form-text">Kosongkan jika tidak ingin mengganti password.</div>
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password_confirmation">Konfirmasi password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password">
        </div>
    </div>
</div>
<div class="card-footer bg-transparent d-flex justify-content-end gap-2 p-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-soft">Batal</a>
    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i> Simpan</button>
</div>
