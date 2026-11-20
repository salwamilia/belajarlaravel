@extends('layouts.master')

@section('content')
    <h2>Daftar produk kami</h2>
    <hr>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <a href="{{ route('product.addProduct') }}" class="btn btn-primary mb-3">
        Tambah Data
    </a>

    <div class="card">
        <div class="card-header">
            Produk Kami
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->name_product }}</td>
                            <td>{{ $product->category->category_name ?? '-' }}</td>
                            <td>{{ $product->stock_product }}</td>
                            <td>Rp {{ number_format($product->price_product, 0, ',', '.') }}</td>
                            <td>{{ $product->desc_product }}</td>
                            <td>
                                <a href="#">
                                    Edit
                                </a>

                                <form action="#" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus product ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;">
                                Belum ada data product.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
