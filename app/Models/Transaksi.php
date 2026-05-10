<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'user_id',
        'barang_id', // 🔥 TAMBAHKAN INI
        'nama_barang',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    public function barang()
    {
        return $this->belongsTo(\App\Models\Barang::class);
    }
}