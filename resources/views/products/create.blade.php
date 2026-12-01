
@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<div class="mb-4">
    <a href="{{ route('products.index') }}" class="text-decoration-none text-muted">
        ← Kembali ke Daftar Produk
    </a>
    <h3 class="fw-bold mt-3 mb-1">Tambah Produk</h3>
    <p class="text-muted">Masukkan informasi produk baru.</p>
</div>

<div class="content-card">
    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Kode Produk</label>
                <input type="text" name="kode_produk" class="form-control"
                       maxlength="20" placeholder="Contoh: PRD001" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control"
                       maxlength="100" placeholder="Masukkan nama produk" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">Pilih kategori</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                    <option value="Alat Tulis">Alat Tulis</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control"
                       min="0" placeholder="Contoh: 15000" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control"
                       min="0" value="0" required>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"
                          placeholder="Tuliskan deskripsi produk (opsional)"></textarea>
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-dark px-4">
                Simpan Produk
            </button>

            <a href="{{ route('products.index') }}" class="btn btn-light border px-4">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
