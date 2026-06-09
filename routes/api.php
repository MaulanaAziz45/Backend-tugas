<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DetailTransaksiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('produk', [ProdukController::class, 'index']);
Route::post('produk', [ProdukController::class, 'store']);
Route::get('produk/{id}', [ProdukController::class, 'show']);
Route::put('produk/{id}', [ProdukController::class, 'update']);
Route::delete('produk/{id}', [ProdukController::class, 'destroy']);


Route::get('metode-pembayaran', [MetodePembayaranController::class, 'index']);
Route::post('metode-pembayaran', [MetodePembayaranController::class, 'store']);
Route::get('metode-pembayaran/{id}', [MetodePembayaranController::class, 'show']);
Route::put('metode-pembayaran/{id}', [MetodePembayaranController::class, 'update']);
Route::delete('metode-pembayaran/{id}', [MetodePembayaranController::class, 'destroy']);

Route::get('transaksi', [TransaksiController::class, 'index']);
Route::post('transaksi', [TransaksiController::class, 'store']);
Route::get('transaksi/{id}', [TransaksiController::class, 'show']);
Route::put('transaksi/{id}', [TransaksiController::class, 'update']);
Route::delete('transaksi/{id}', [TransaksiController::class, 'destroy']);

Route::get('detail-transaksi', [DetailTransaksiController::class, 'index']);
Route::post('detail-transaksi', [DetailTransaksiController::class, 'store']);
Route::get('detail-transaksi/{id}', [DetailTransaksiController::class, 'show']);
Route::put('detail-transaksi/{id}', [DetailTransaksiController::class, 'update']);
Route::delete('detail-transaksi/{id}', [DetailTransaksiController::class, 'destroy']);