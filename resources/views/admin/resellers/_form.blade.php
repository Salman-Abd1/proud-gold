<div class="card">
    <div class="card-body">
         @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <label for="name" class="form-label">Nama Reseller/Toko</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $reseller->name ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label for="location" class="form-label">Lokasi (Kota)</label>
            <input type="text" class="form-control" id="location" name="location" value="{{ old('location', $reseller->location ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label for="phoneNumber" class="form-label">Nomor Telepon</label>
            <input type="text" class="form-control" id="phoneNumber" name="phoneNumber" value="{{ old('phoneNumber', $reseller->phoneNumber ?? '') }}" required>
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.resellers.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</div>
