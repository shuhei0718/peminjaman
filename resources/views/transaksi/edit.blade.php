@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-12">

        <div class="card my-4">

            <!-- Header -->
            <div class="card-header bg-gradient-warning text-white">
                <h6 class="mb-0">Edit Transaksi</h6>
            </div>

            <!-- Body -->
            <div class="card-body">

                <form action="/transaksi/{{ $transaksi->id }}/update" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="{{ $transaksi->nama_barang }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control" value="{{ $transaksi->tanggal_pinjam }}" required>
                    </div>

                    <button type="submit" class="btn bg-gradient-success">
                        Update
                    </button>

                    <a href="/transaksi" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection