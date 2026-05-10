<!DOCTYPE html>
<html>

<head>
    <title>Tambah Transaksi</title>
</head>

<body>

    <h2>Form Peminjaman Barang</h2>

    <form action="/transaksi/store" method="POST">
        @csrf

        <!-- Nama Peminjam -->
        <label>Nama Peminjam:</label><br>
        <input type="text" name="nama_peminjam" required><br><br>

        <!-- Pilih Barang -->
        <label>Pilih Barang:</label><br>
        <select name="barang_id" required>
            <option value="">-- Pilih Barang --</option>
            @foreach($barangs as $barang)
                <option value="{{ $barang->id }}">
                    {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                </option>
            @endforeach
        </select><br><br>

        <!-- Tanggal Pinjam -->
        <label>Tanggal Pinjam:</label><br>
        <input type="date" name="tanggal_pinjam" required><br><br>

        <!-- Tombol -->
        <button type="submit">Simpan</button>

    </form>

</body>

</html>