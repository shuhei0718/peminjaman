<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::latest()->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $barangs = Barang::all();
        return view('transaksi.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'tanggal_pinjam' => 'required|date',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // ❗ cek stok
        if ($barang->stok < 1) {
            return redirect()->back()->with('error', 'Stok barang habis');
        }

        Transaksi::create([
            'user_id' => Auth::id(),
            'barang_id' => $barang->id,
            'nama_barang' => $barang->nama_barang,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'dipinjam'
        ]);

        // ❗ kurangi stok
        $barang->update([
            'stok' => $barang->stok - 1
        ]);

        return redirect('/transaksi')->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $barangs = Barang::all();
        return view('transaksi.edit', compact('transaksi', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'status' => 'required'
        ]);

        $transaksi = Transaksi::findOrFail($id);

        $transaksi->update([
            'barang_id' => $request->barang_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => $request->status,
        ]);

        return redirect('/transaksi')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect('/transaksi')->with('success', 'Data berhasil dihapus');
    }

    public function kembalikan($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $barang = Barang::find($transaksi->barang_id);

        if ($barang) {
            $barang->update([
                'stok' => $barang->stok + 1
            ]);
        }

        $transaksi->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now()
        ]);

        return redirect('/transaksi')->with('success', 'Barang berhasil dikembalikan');
    }
}