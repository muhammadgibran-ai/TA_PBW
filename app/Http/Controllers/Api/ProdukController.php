<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Barang::where('is_hidden', 0)->orderBy('nama_barang')->get()->map(fn($b) => [
            'id_barang' => $b->id_barang,
            'nama_barang' => $b->nama_barang,
            'stok_barang' => (int) $b->stok_barang,
            'satuan' => $b->satuan,
            'harga_satuan' => (float) $b->harga_satuan,
            'gambar_barang' => $b->gambar_barang ?? '',
        ]);

        return response()->json(['ok' => true, 'data' => $produk])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }
}
