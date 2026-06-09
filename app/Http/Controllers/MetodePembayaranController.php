<?php

namespace App\Http\Controllers;

use App\Models\MetodePembayaran;
use Illuminate\Http\Request;

class MetodePembayaranController extends Controller
{
    public function index()
    {
        return MetodePembayaran::all();
    }

    public function store(Request $request)
    {
        return MetodePembayaran::create($request->all());
    }

    public function show($id)
    {
        return MetodePembayaran::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $metode = MetodePembayaran::findOrFail($id);

        $metode->update($request->all());

        return $metode;
    }

    public function destroy($id)
    {
        MetodePembayaran::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}