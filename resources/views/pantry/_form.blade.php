<div class="card-body p-4">

    <div class="pantry-form-intro mb-4">

        <div class="pantry-food-icon">
            <i class="bi bi-carrot"></i>
        </div>

        <div>
            <div class="fw-bold">What's in your kitchen? 🥕</div>

            <div class="small text-muted">
                Yuk, catat persediaan bahan makananmu.
            </div>
        </div>

    </div>

    <div class="mb-3">

        <label for="name" class="form-label">
            Nama bahan *
        </label>

        <input
            type="text"
            name="name"
            id="name"
            value="{{ old('name', $item->name) }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="Contoh: Telur ayam"
            maxlength="100"
            required
        >

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <div class="row g-3 mb-3">

        <div class="col-sm-6">

            <label for="quantity" class="form-label">
                Jumlah stok *
            </label>

            <input
                type="number"
                name="quantity"
                id="quantity"
                value="{{ old('quantity', $item->quantity) }}"
                class="form-control @error('quantity') is-invalid @enderror"
                min="0.01"
                step="0.01"
                required
            >

            @error('quantity')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

        <div class="col-sm-6">

            <label for="unit" class="form-label">
                Satuan *
            </label>

            <select
                name="unit"
                id="unit"
                class="form-select @error('unit') is-invalid @enderror"
                required
            >

                <option value="">Pilih satuan</option>

                @foreach ([
                    'buah', 'butir', 'gram', 'kg',
                    'ml', 'liter', 'ikat', 'bungkus',
                    'botol', 'pcs', 'sachet', 'lembar'
                ] as $unit)

                    <option
                        value="{{ $unit }}"
                        @selected(old('unit', $item->unit) === $unit)
                    >
                        {{ ucfirst($unit) }}
                    </option>

                @endforeach

            </select>

            @error('unit')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>

    </div>

    <div class="row g-3 mb-3">

        <div class="col-sm-6">

            <label for="minimum_stock" class="form-label">
                Batas stok minimum
            </label>

            <input
                type="number"
                name="minimum_stock"
                id="minimum_stock"
                value="{{ old('minimum_stock', $item->minimum_stock ?? 0) }}"
                class="form-control"
                min="0"
                step="0.01"
            >

            <div class="form-text">
                Untuk memberi tanda saat stok mulai menipis.
            </div>

        </div>

        <div class="col-sm-6">

            <label for="expiry_date" class="form-label">
                Tanggal kedaluwarsa
            </label>

            <input
                type="date"
                name="expiry_date"
                id="expiry_date"
                value="{{ old('expiry_date', $item->expiry_date?->toDateString()) }}"
                class="form-control"
            >

        </div>

    </div>

    <div class="row g-3">

        <div class="col-sm-6">

            <label for="location" class="form-label">
                Lokasi penyimpanan
            </label>

            <select name="location" id="location" class="form-select">

                <option value="">Pilih lokasi</option>

                @foreach ([
                    'Kulkas',
                    'Freezer',
                    'Rak dapur',
                    'Lemari penyimpanan',
                    'Lainnya'
                ] as $location)

                    <option
                        value="{{ $location }}"
                        @selected(old('location', $item->location) === $location)
                    >
                        {{ $location }}
                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-sm-6">

            <label for="notes" class="form-label">
                Catatan
            </label>

            <input
                type="text"
                name="notes"
                id="notes"
                value="{{ old('notes', $item->notes) }}"
                class="form-control"
                maxlength="255"
                placeholder="Opsional"
            >

        </div>

    </div>

</div>

<div class="card-footer bg-transparent d-flex justify-content-end gap-2 p-3">

    <a href="{{ route('pantry.index') }}" class="btn btn-soft">
        Batal
    </a>

    <button class="btn btn-primary">
        <i class="bi bi-check2 me-1"></i>
        Simpan bahan
    </button>

</div>