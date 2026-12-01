
@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="mb-4">
    <a href="{{ route('products.index') }}" class="text-decoration-none text-muted">
        ← Kembali ke Daftar Produk
    </a>
    <h3 class="fw-bold mt-3 mb-1">Edit Produk</h3>
    <p class="text-muted">Perbarui informasi produk.</p>
</div>

<div class="content-card">
    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Kode Produk</label>
                <input type="text" name="kode_produk" class="form-control"
                    maxlength="20" value="{{ $product->kode_produk }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control"
                    maxlength="100" value="{{ $product->nama_produk }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    @foreach(['Makanan', 'Minuman', 'Alat Tulis', 'Elektronik', 'Lainnya'] as $kategori)
                        <option value="{{ $kategori }}"
                            {{ $product->kategori == $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control"
                    min="0" value="{{ $product->harga }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control"
                    min="0" value="{{ $product->stok }}" required>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4">{{ $product->deskripsi }}</textarea>
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-dark px-4">
                Simpan Perubahan
            </button>

            <a href="{{ route('products.index') }}" class="btn btn-light border px-4">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
