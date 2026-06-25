<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Petugas;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = Petugas::orderByDesc('id_petugas')->paginate(5);
        return view('admin.petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('admin.petugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_petugas' => 'required|string|max:50|unique:petugas,id_petugas',
            'nama_petugas' => 'required|string|max:255',
        ]);

        Petugas::create($request->only(['id_petugas', 'nama_petugas']));
        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $petugas = Petugas::findOrFail($id);
        return view('admin.petugas.edit', compact('petugas'));
    }

    public function update(Request $request, string $id)
    {
        $petugas = Petugas::findOrFail($id);
        $request->validate(['nama_petugas' => 'required|string|max:255']);
        $petugas->update($request->only(['nama_petugas']));
        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil diubah.');
    }

    public function destroy(string $id)
    {
        Petugas::findOrFail($id)->delete();
        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil dihapus.');
    }
}
