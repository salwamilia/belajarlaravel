@extends('layouts.master')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h1 class="h3 mb-1">Edit kategori</h1>
                    <p class="text-muted mb-0">Perbarui informasi kategori produk.</p>
                </div>
                <a href="{{ route('category.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <form action="{{ route('category.update', $category) }}" method="POST" class="card shadow-sm">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="category_name" class="form-label">Nama kategori</label>
                        <input
                            type="text"
                            id="category_name"
                            name="category_name"
                            value="{{ old('category_name', $category->category_name) }}"
                            class="form-control @error('category_name') is-invalid @enderror"
                        >
                        @error('category_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-1">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="form-control @error('description') is-invalid @enderror"
                        >{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2 p-3">
                    <a href="{{ route('category.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
