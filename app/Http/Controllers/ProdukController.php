<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        return Produk::all();
    }

    public function store(Request $request)
    {
        $produk = Produk::create($request->all());

        return response()->json($produk);
    }

    public function show($id)
    {
        return Produk::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $produk->update($request->all());

        return response()->json($produk);
    }

    public function destroy($id)
    {
        Produk::destroy($id);

        return response()->json([
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}