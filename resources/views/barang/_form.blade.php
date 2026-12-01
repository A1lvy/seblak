<div class="mb-3">
    <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
    <input
        type="text"
        class="form-control @error('nama_barang') is-invalid @enderror"
        id="nama_barang"
        name="nama_barang"
        value="{{ old('nama_barang', $barang->nama_barang ?? '') }}"
        placeholder="Contoh: Seblak Ceker Pedas"
        required
    >
    @error('nama_barang')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea
        class="form-control @error('deskripsi') is-invalid @enderror"
        id="deskripsi"
        name="deskripsi"
        rows="3"
        placeholder="Deskripsi singkat produk (opsional)"
    >{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
        <input
            type="number"
            step="0.01"
            min="0"
            class="form-control @error('harga') is-invalid @enderror"
            id="harga"
            name="harga"
            value="{{ old('harga', $barang->harga ?? '') }}"
            placeholder="Contoh: 15000"
            required
        >
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
        <input
            type="number"
            step="1"
            min="0"
            class="form-control @error('stok') is-invalid @enderror"
            id="stok"
            name="stok"
            value="{{ old('stok', $barang->stok ?? '') }}"
            placeholder="Contoh: 25"
            required
        >
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
