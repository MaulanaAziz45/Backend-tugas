<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'produk_id';

    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'gambar',
        'warna',
        'kategori',
        'ukuran',
        'stok'
    ];

    public function detailTransaksi()
    {
        return $this->hasMany(
            DetailTransaksi::class,
            'produk_id',
            'produk_id'
        );
    }

    public function transaksi()
    {
        return $this->belongsToMany(
            Transaksi::class,
            'detail_transaksi',
            'produk_id',
            'transaksi_id'
        );
    }
}