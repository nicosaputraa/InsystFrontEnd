@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>Daftar Produk</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddProduct">
            Tambah Produk
        </button>
    </div>

<table class="table table-striped" id="productTable">
    <thead class="table-dark text-center">  {{-- CENTER semua header --}}
        <tr>
            <th class="text-center">ID</th>
            <th class="text-center ">Nama</th>
            <th class="text-center ">Harga</th>
            <th class="text-center ">Stok</th>
            <th class="text-center ">Dibuat</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $p)
            <tr>
            <td class="text-center border-end">{{ $p->id }}</td>
            <td class="border-end">{{ $p->name }}</td>
            <td class="text-end border-end">{{ $p->price }}</td>
            <td class="text-center border-end">{{ $p->stock }}</td>
            <td class="text-center border-end">{{ $p->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>


    <div class="modal fade" id="modalAddProduct" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Produk</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="formAddProduct">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="prodName">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" class="form-control" id="prodPrice">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" id="prodStock">
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" id="btnSaveProduct">Simpan</button>
                </div>
            </div>
        </div>
    </div>

@endsection
