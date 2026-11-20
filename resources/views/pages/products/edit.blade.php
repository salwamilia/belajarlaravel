@extends('layouts.master')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <p class="text-uppercase text-muted small mb-1">Inventaris / Produk</p>
                    <h1 class="h3 mb-1">Edit produk</h1>
                    <p class="text-muted mb-0">Perbarui informasi produk.</p>
                </div>
                <a href="{{ route('product.index') }}" class="btn btn-outline-secondary flex-shrink-0">
                    Kembali
                </a>
            </div>

            <form action="{{ route('product.update', $updated_produk->id_product) }}" method="POST" class="card shadow-sm">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="name_product" class="form-label">Nama produk</label>
                        <input
                            type="text"
                            id="name_product"
                            name="name_product"
                            value="{{ old('name_product', $updated_produk->name_product) }}"
                            class="form-control @error('name_product') is-invalid @enderror"
                        >
                        @error('name_product')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="id_category" class="form-label">Kategori</label>
                        <select
                            id="id_category"
                            name="id_category"
                            class="form-select @error('id_category') is-invalid @enderror"
                        >
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('id_category', $updated_produk->id_category) == $category->id)
                                >
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="stock_product" class="form-label">Stok</label>
                            <input
                                type="number"
                                id="stock_product"
                                name="stock_product"
                                value="{{ old('stock_product', $updated_produk->stock_product) }}"
                                class="form-control @error('stock_product') is-invalid @enderror"
                            >
                            @error('stock_product')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="price_product" class="form-label">Harga (Rp)</label>
                            <input
                                type="number"
                                id="price_product"
                                name="price_product"
                                value="{{ old('price_product', $updated_produk->price_product) }}"
                                step="1"
                                class="form-control @error('price_product') is-invalid @enderror"
                            >
                            @error('price_product')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-1">
                        <label for="desc_product" class="form-label">Deskripsi</label>
                        <textarea
                            id="desc_product"
                            name="desc_product"
                            rows="4"
                            class="form-control @error('desc_product') is-invalid @enderror"
                        >{{ old('desc_product', $updated_produk->desc_product) }}</textarea>
                        @error('desc_product')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="card-footer bg-white d-flex justify-content-end gap-2 p-3">
                    <a href="{{ route('product.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">Update Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection