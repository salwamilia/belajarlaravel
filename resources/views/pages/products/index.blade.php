@extends('layouts.master')

@section('content')
    <h2>Daftar produk kami</h2>
    <hr>

    @if (session('message'))
        <div class="alert alert-success" role="alert">{{ session('message') }}</div>
    @endif

    <a href="{{ route('product.addProduct') }}" class="btn btn-primary mb-3">
        Tambah Data
    </a>

    <div class="card">
        <div class="card-header">
            Produk Kami
        </div>

        @if (isset($data_toko))
            <div class="alert alert-primary m-3 mb-0">
                <b>Nama Toko : </b>{{ $data_toko['nama_toko'] }}<br>
                <b>Alamat Toko : </b>{{ $data_toko['alamat_toko'] }}<br>
                <b>Status Toko : </b>{{ $data_toko['status_toko'] }}
            </div>
        @endif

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
                            <td>{{ ($products->perPage() * ($products->currentPage() - 1)) + $loop->iteration }}</td>
                            <td>{{ $product->name_product }}</td>
                            <td>{{ $product->category->category_name ?? '-' }}</td>
                            <td>{{ $product->stock_product }}</td>
                            <td>Rp {{ number_format($product->price_product, 0, ',', '.') }}</td>
                            <td>{{ $product->desc_product }}</td>
                            <td>
                                <a href="#" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="#" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus product ini?')">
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

            <div class="mt-3">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>

            @if ($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="mt-2">
                    <div>Halaman : {{ $products->currentPage() }}</div>
                    <div>Jumlah Data : {{ $products->total() }}</div>
                    <div>Data Per Halaman : {{ $products->perPage() }}</div>
                </div>
            @endif
        </div>
    </div>
@endsection