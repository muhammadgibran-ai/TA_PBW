<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::orderByDesc('id_barang')->paginate(5);
        return view('admin.barang.index', compact('barang'));
    }



    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);
        return view('admin.barang.edit', compact('barang'));
    }

    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok_barang' => 'required|integer|min:0',
            'satuan' => 'nullable|string|max:50',
            'harga_beli' => 'required|numeric|min:0',
            'harga_satuan' => 'required|numeric|min:0',
            'gambar_barang' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_hidden' => 'nullable|boolean',
        ]);

        $data = $request->only(['nama_barang', 'stok_barang', 'satuan', 'harga_beli', 'harga_satuan']);
        $data['is_hidden'] = $request->boolean('is_hidden');

        if ($request->hasFile('gambar_barang')) {
            $path = $request->file('gambar_barang')->store('barang', 'public');
            $data['gambar_barang'] = 'storage/' . $path;
        }

        $barang->update($data);
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diubah.');
    }

    public function destroy(string $id)
    {
        Barang::findOrFail($id)->delete();
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}
