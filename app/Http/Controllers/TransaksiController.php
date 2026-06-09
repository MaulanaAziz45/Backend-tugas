<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        return Transaksi::with([
            'user',
            'metode',
            'detailTransaksi'
        ])->get();
    }

    public function store(Request $request)
    {
        $transaksi = Transaksi::create([
            'tanggal' => now(),
            'user_id' => $request->user_id,
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        return response()->json($transaksi);
    }

    public function show($id)
    {
        return Transaksi::with([
            'user',
            'metode',
            'detailTransaksi'
        ])->findOrFail($id);
    }

    public function destroy($id)
    {
        Transaksi::destroy($id);

        return response()->json([
            'message' => 'Transaksi berhasil dihapus'
        ]);
    }
}