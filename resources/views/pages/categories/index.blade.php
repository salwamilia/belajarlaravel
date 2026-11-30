@extends('layouts.master')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Daftar kategori</h1>
        <a href="{{ route('category.create') }}" class="btn btn-primary">Tambah kategori</a>
    </div>

    @if (session('message'))
        <div class="alert alert-success" role="alert">{{ session('message') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header">Kategori produk</div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nama kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->category_name }}</td>
                            <td>{{ $category->description }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('category.show', $category) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('category.edit', $category) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('category.destroy', $category) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div>
                {{ $categories->links('pagination::bootstrap-5') }}
                Halaman : {{ $categories->currentPage() }} <br />
                Jumlah Data : {{ $categories->total() }} <br />
                Data Per Halaman : {{ $categories->perPage() }} <br />
            </div>
        </div>
    </div>
@endsection
