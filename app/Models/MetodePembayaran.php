<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodePembayaran extends Model
{
    protected $table = 'metode_pembayaran';
    protected $primaryKey = 'metode_id';

    protected $fillable = [
        'nama_metode',
        'nomor_rekening',
        'atas_nama'
    ];

    public function transaksi()
    {
        return $this->hasMany(
            Transaksi::class,
            'metode_pembayaran',
            'metode_id'
        );
    }
}