<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nota;
use App\Models\DetailNota;
use App\Models\Barang;
use App\Models\Customer;
use App\Models\Petugas;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    public function index()
    {
        $nota = Nota::with(['customer', 'petugas'])->orderByDesc('id_nota')->paginate(5);
        return view('admin.nota.index', compact('nota'));
    }

    public function create()
    {
        $customers = Customer::orderByDesc('id_customer')->get();
        $petugas = Petugas::orderByDesc('id_petugas')->get();
        return view('admin.nota.create', compact('customers', 'petugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_nota' => 'required|integer|unique:nota,id_nota',
            'tanggal_nota' => 'required|date',
            'id_customer' => 'required|exists:customer,id_customer',
            'id_petugas' => 'required|exists:petugas,id_petugas',
        ]);

        Nota::create([
            'id_nota' => $request->id_nota,
            'tanggal_nota' => parse_date_input($request->tanggal_nota),
            'total' => 0,
            'id_customer' => $request->id_customer,
            'id_petugas' => $request->id_petugas,
        ]);

        return redirect()->route('admin.nota.detail', $request->id_nota)->with('success', 'Nota berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $nota = Nota::findOrFail($id);
        $customers = Customer::orderByDesc('id_customer')->get();
        $petugas = Petugas::orderByDesc('id_petugas')->get();
        return view('admin.nota.edit', compact('nota', 'customers', 'petugas'));
    }

    public function update(Request $request, int $id)
    {
        $nota = Nota::findOrFail($id);
        $request->validate([
            'tanggal_nota' => 'required|date',
            'id_customer' => 'required|exists:customer,id_customer',
            'id_petugas' => 'required|exists:petugas,id_petugas',
        ]);

        $nota->update([
            'tanggal_nota' => parse_date_input($request->tanggal_nota),
            'id_customer' => $request->id_customer,
            'id_petugas' => $request->id_petugas,
        ]);

        return redirect()->route('admin.nota.index')->with('success', 'Nota berhasil diubah.');
    }

    public function destroy(int $id)
    {
        Nota::findOrFail($id)->delete();
        return redirect()->route('admin.nota.index')->with('success', 'Nota berhasil dihapus.');
    }

    // Detail methods
    public function detail(int $id)
    {
        $nota = Nota::with(['customer', 'petugas'])->findOrFail($id);
        $details = DetailNota::with('barang')->where('id_nota', $id)->get();
        return view('admin.nota.detail', compact('nota', 'details'));
    }

    public function detailCreate(int $id)
    {
        $nota = Nota::findOrFail($id);
        $barang = Barang::where('is_hidden', 0)->orWhere('stok_barang', '>', 0)->orderBy('nama_barang')->get();
        return view('admin.nota.detail-create', compact('nota', 'barang'));
    }

    public function detailStore(Request $request, int $id)
    {
        $nota = Nota::findOrFail($id);
        $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'banyaknya' => 'required|integer|min:1',
        ]);

        $barang = Barang::findOrFail($request->id_barang);
        $jumlah = $barang->harga_satuan * $request->banyaknya;

        DetailNota::create([
            'id_nota' => $id,
            'id_barang' => $request->id_barang,
            'banyaknya' => $request->banyaknya,
            'jumlah' => $jumlah,
        ]);

        // Adjust stock (sales reduce stock)
        $barang->decrement('stok_barang', $request->banyaknya);
        $nota->recalculateTotal();

        return redirect()->route('admin.nota.detail', $id)->with('success', 'Detail berhasil ditambahkan.');
    }

    public function detailEdit(int $notaId, string $barangId)
    {
        $nota = Nota::findOrFail($notaId);
        $detail = DetailNota::where('id_nota', $notaId)->where('id_barang', $barangId)->firstOrFail();
        $barang = Barang::orderBy('nama_barang')->get();
        return view('admin.nota.detail-edit', compact('nota', 'detail', 'barang'));
    }

    public function detailUpdate(Request $request, int $notaId, string $barangId)
    {
        $nota = Nota::findOrFail($notaId);
        $detail = DetailNota::where('id_nota', $notaId)->where('id_barang', $barangId)->firstOrFail();
        $request->validate(['banyaknya' => 'required|integer|min:1']);

        $barang = Barang::findOrFail($barangId);
        $oldQty = $detail->banyaknya;
        $newQty = $request->banyaknya;
        $jumlah = $barang->harga_satuan * $newQty;

        // Adjust stock
        $barang->increment('stok_barang', $oldQty);
        $barang->decrement('stok_barang', $newQty);

        $detail->update(['banyaknya' => $newQty, 'jumlah' => $jumlah]);
        $nota->recalculateTotal();

        return redirect()->route('admin.nota.detail', $notaId)->with('success', 'Detail berhasil diubah.');
    }

    public function detailDestroy(int $notaId, string $barangId)
    {
        $detail = DetailNota::where('id_nota', $notaId)->where('id_barang', $barangId)->firstOrFail();
        $barang = Barang::findOrFail($barangId);

        // Restore stock
        $barang->increment('stok_barang', $detail->banyaknya);
        $detail->delete();

        $nota = Nota::findOrFail($notaId);
        $nota->recalculateTotal();

        return redirect()->route('admin.nota.detail', $notaId)->with('success', 'Detail berhasil dihapus.');
    }

    public function cetak(int $id)
    {
        $nota = Nota::with(['customer', 'petugas'])->findOrFail($id);
        $details = DetailNota::with('barang')->where('id_nota', $id)->get();
        return view('admin.nota.cetak', compact('nota', 'details'));
    }
}
