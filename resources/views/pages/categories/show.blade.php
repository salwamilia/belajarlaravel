@extends('layouts.master')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <p class="text-uppercase text-muted small mb-1">Kategori</p>
            <h1 class="h3 mb-1">{{ $category->category_name }}</h1>
            <p class="text-muted mb-0">{{ $category->description }}</p>
        </div>
        <a href="{{ route('category.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-header">Produk dalam kategori ini</div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                @forelse ($category->products as $product)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $product->name_product }}</span>
                        <span>Stok: {{ $product->stock_product }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada produk dalam kategori ini.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
