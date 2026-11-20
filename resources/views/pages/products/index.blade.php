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
                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#hapus{{ $product->id_product }}"
                                >
                                    Hapus
                                </button>
                                <a href="{{ route('product.edit', $product->id_product) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                <a href="{{ route('product.show', $product->id_product) }}" class="btn btn-info btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data product.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $products->links('pagination::bootstrap-5') }}

                @if ($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="mt-2">
                        <div>Halaman : {{ $products->currentPage() }}</div>
                        <div>Jumlah Data : {{ $products->total() }}</div>
                        <div>Data Per Halaman : {{ $products->perPage() }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @foreach($products as $product)
        <div class="modal fade" id="hapus{{ $product->id_product }}" tabindex="-1"
            aria-labelledby="hapusLabel{{ $product->id_product }}" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('product.destroy', $product->id_product) }}" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="hapusLabel{{ $product->id_product }}">KONFIRMASI ULANG !!!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah anda yakin akan menghapus data {{ $product->name_product }} ini?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus Data</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection