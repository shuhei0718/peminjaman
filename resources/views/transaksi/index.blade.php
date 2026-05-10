@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-12">

        <div class="card my-4">

            <!-- Header -->
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center">
                    <h6 class="text-white text-capitalize ps-3 mb-0">Data Transaksi</h6>

                    <a href="/transaksi/create" class="btn btn-sm bg-gradient-primary me-3">
                        + Tambah
                    </a>
                </div>
            </div>

            <!-- Body -->
            <div class="card-body px-0 pb-2">

                @if(session('success'))
                    <div class="alert alert-success mx-3">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">

                        <!-- HEADER -->
                        <thead>
                            <tr>
                                <th class="text-secondary text-xs font-weight-bolder">No</th>
                                <th class="text-secondary text-xs font-weight-bolder">Nama Barang</th>
                                <th class="text-secondary text-xs font-weight-bolder">Tanggal Pinjam</th>
                                <th class="text-secondary text-xs font-weight-bolder">Tanggal Kembali</th>
                                <th class="text-secondary text-xs font-weight-bolder">Status</th>
                                <th class="text-secondary text-xs font-weight-bolder">Aksi</th>
                            </tr>
                        </thead>

                        <!-- BODY -->
                        <tbody>
                            @forelse($transaksis as $index => $t)
                            <tr>
                                <td class="text-sm px-3">{{ $index + 1 }}</td>

                                <!-- 🔥 FIX ERROR DI SINI -->
                                <td class="text-sm">
                                    {{ $t->barang->nama_barang ?? $t->nama_barang }}
                                </td>

                                <td class="text-sm">{{ $t->tanggal_pinjam }}</td>

                                <td class="text-sm">
                                    @if($t->tanggal_kembali)
                                        {{ $t->tanggal_kembali }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if($t->status == 'dipinjam')
                                        <span class="badge bg-gradient-warning">Dipinjam</span>
                                    @else
                                        <span class="badge bg-gradient-success">Dikembalikan</span>
                                    @endif
                                </td>

                                <td class="text-sm">

                                    <!-- EDIT -->
                                    <a href="/transaksi/{{ $t->id }}/edit" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <!-- HAPUS -->
                                    <form action="/transaksi/{{ $t->id }}/delete" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                            Hapus
                                        </button>
                                    </form>

                                    <!-- KEMBALIKAN -->
                                    @if($t->status == 'dipinjam')
                                    <form action="/transaksi/{{ $t->id }}/kembalikan" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            Kembalikan
                                        </button>
                                    </form>
                                    @endif

                                </td>
                            </tr>

                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-sm py-4">
                                    Belum ada data transaksi
                                </td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection