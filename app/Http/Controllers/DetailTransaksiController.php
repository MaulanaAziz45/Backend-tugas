<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use Illuminate\Http\Request;

class DetailTransaksiController extends Controller
{
    public function index()
    {
        return DetailTransaksi::with([
            'produk',
            'transaksi'
        ])->get();
    }

    public function store(Request $request)
    {
        $detail = DetailTransaksi::create([
            'transaksi_id' => $request->transaksi_id,
            'produk_id' => $request->produk_id,
            'harga' => $request->harga,
            'warna' => $request->warna,
            'ukuran' => $request->ukuran,
            'jumlah' => $request->jumlah,
        ]);

        return response()->json($detail);
    }

    public function show($id)
    {
        return DetailTransaksi::with([
            'produk',
            'transaksi'
        ])->findOrFail($id);
    }

    public function destroy($id)
    {
        DetailTransaksi::destroy($id);

        return response()->json([
            'message' => 'Detail transaksi berhasil dihapus'
        ]);
    }
}