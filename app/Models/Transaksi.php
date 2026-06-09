<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'transaksi_id';

    protected $fillable = [
        'tanggal',
        'user_id',
        'metode_pembayaran'
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id'
        );
    }

    public function detailTransaksi()
    {
        return $this->hasMany(
            DetailTransaksi::class,
            'transaksi_id',
            'transaksi_id'
        );
    }

    public function produk()
    {
        return $this->belongsToMany(
            Produk::class,
            'detail_transaksi',
            'transaksi_id',
            'produk_id'
        );
    }

    public function metode()
    {
        return $this->belongsTo(
            MetodePembayaran::class,
            'metode_pembayaran',
            'metode_id'
        );
    }
}