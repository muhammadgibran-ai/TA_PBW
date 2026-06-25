<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::orderByDesc('id_supplier')->paginate(5);
        return view('admin.supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_supplier' => 'required|string|max:50|unique:supplier,id_supplier',
            'nama_supplier' => 'required|string|max:255',
            'alamat_supplier' => 'nullable|string',
            'no_telp_supplier' => 'nullable|string|max:50',
        ]);

        Supplier::create($request->only(['id_supplier', 'nama_supplier', 'alamat_supplier', 'no_telp_supplier']));
        return redirect()->route('admin.supplier.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('admin.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'alamat_supplier' => 'nullable|string',
            'no_telp_supplier' => 'nullable|string|max:50',
        ]);
        $supplier->update($request->only(['nama_supplier', 'alamat_supplier', 'no_telp_supplier']));
        return redirect()->route('admin.supplier.index')->with('success', 'Supplier berhasil diubah.');
    }

    public function destroy(string $id)
    {
        Supplier::findOrFail($id)->delete();
        return redirect()->route('admin.supplier.index')->with('success', 'Supplier berhasil dihapus.');
    }
}
