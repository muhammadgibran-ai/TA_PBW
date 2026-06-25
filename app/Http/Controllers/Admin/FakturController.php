<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faktur;
use App\Models\DetailFaktur;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\Petugas;
use Illuminate\Http\Request;

class FakturController extends Controller
{
    public function index()
    {
        $faktur = Faktur::with(['supplier', 'petugas'])->orderByDesc('id_faktur')->paginate(5);
        return view('admin.faktur.index', compact('faktur'));
    }

    public function create()
    {
        $suppliers = Supplier::orderByDesc('id_supplier')->get();
        $petugas = Petugas::orderBy('nama_petugas')->get();
        return view('admin.faktur.create', compact('suppliers', 'petugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_faktur' => 'required|integer|unique:faktur,id_faktur',
            'no_faktur' => 'nullable|string|max:100',
            'tanggal_faktur' => 'required|date',
            'id_supplier' => 'required|exists:supplier,id_supplier',
            'id_petugas' => 'required|exists:petugas,id_petugas',
        ]);

        Faktur::create([
            'id_faktur' => $request->id_faktur,
            'no_faktur' => $request->no_faktur,
            'tanggal_faktur' => parse_date_input($request->tanggal_faktur),
            'total' => 0,
            'id_supplier' => $request->id_supplier,
            'id_petugas' => $request->id_petugas,
        ]);

        return redirect()->route('admin.faktur.detail', $request->id_faktur)->with('success', 'Faktur berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $faktur = Faktur::findOrFail($id);
        $suppliers = Supplier::orderByDesc('id_supplier')->get();
        $petugas = Petugas::orderBy('nama_petugas')->get();
        return view('admin.faktur.edit', compact('faktur', 'suppliers', 'petugas'));
    }

    public function update(Request $request, int $id)
    {
        $faktur = Faktur::findOrFail($id);
        $request->validate([
            'no_faktur' => 'nullable|string|max:100',
            'tanggal_faktur' => 'required|date',
            'id_supplier' => 'required|exists:supplier,id_supplier',
            'id_petugas' => 'required|exists:petugas,id_petugas',
        ]);

        $faktur->update([
            'no_faktur' => $request->no_faktur,
            'tanggal_faktur' => parse_date_input($request->tanggal_faktur),
            'id_supplier' => $request->id_supplier,
            'id_petugas' => $request->id_petugas,
        ]);

        return redirect()->route('admin.faktur.index')->with('success', 'Faktur berhasil diubah.');
    }

    public function destroy(int $id)
    {
        Faktur::findOrFail($id)->delete();
        return redirect()->route('admin.faktur.index')->with('success', 'Faktur berhasil dihapus.');
    }

    public function detail(int $id)
    {
        $faktur = Faktur::with('supplier')->findOrFail($id);
        $details = DetailFaktur::with('barang')->where('id_faktur', $id)->get();
        return view('admin.faktur.detail', compact('faktur', 'details'));
    }

    public function detailCreate(int $id)
    {
        $faktur = Faktur::findOrFail($id);
        $barang = Barang::where('is_hidden', 0)->orderBy('nama_barang')->get();
        return view('admin.faktur.detail-create', compact('faktur', 'barang'));
    }

    public function detailStore(Request $request, int $id)
    {
        $faktur = Faktur::findOrFail($id);

        if ($request->id_barang === 'NEW_PRODUCT') {
            $request->validate([
                'new_id_barang' => 'required|string|max:50|unique:barang,id_barang',
                'new_nama_barang' => 'required|string|max:255',
                'new_satuan' => 'nullable|string|max:50',
                'new_harga_jual' => 'required|numeric|min:0',
                'quantity' => 'required|integer|min:1',
                'harga_beli' => 'required|numeric|min:0',
                'new_gambar_barang' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'new_is_hidden' => 'nullable|boolean',
            ]);

            $hargaBeli = (float) $request->harga_beli;

            $data = [
                'id_barang' => $request->new_id_barang,
                'nama_barang' => $request->new_nama_barang,
                'satuan' => $request->new_satuan,
                'harga_beli' => $hargaBeli,
                'harga_satuan' => $request->new_harga_jual,
                'stok_barang' => 0,
                'is_hidden' => $request->boolean('new_is_hidden'),
            ];

            if ($request->hasFile('new_gambar_barang')) {
                $path = $request->file('new_gambar_barang')->store('barang', 'public');
                $data['gambar_barang'] = 'storage/' . $path;
            }

            $barang = Barang::create($data);

            $idBarang = $barang->id_barang;
        } else {
            $request->validate([
                'id_barang' => 'required|exists:barang,id_barang',
                'quantity' => 'required|integer|min:1',
                'harga_beli' => 'required|numeric|min:0',
            ]);

            $selectedBarang = Barang::findOrFail($request->id_barang);
            $hargaBeli = (float) $request->harga_beli;

            // Extract base ID (remove any -digit suffix at the end)
            $baseId = preg_replace('/-\d+$/', '', $selectedBarang->id_barang);

            // Find all existing batches of this product
            $existingBarangs = Barang::where('id_barang', $baseId)
                ->orWhere('id_barang', 'like', $baseId . '-%')
                ->get();

            // Find if there is an existing batch with the same harga_beli
            $targetBarang = null;
            foreach ($existingBarangs as $eb) {
                if (abs((float)$eb->harga_beli - $hargaBeli) < 0.01) {
                    $targetBarang = $eb;
                    break;
                }
            }

            if (!$targetBarang) {
                // Determine max suffix number
                $maxSuffix = 0;
                foreach ($existingBarangs as $eb) {
                    if (preg_match('/-(\d+)$/', $eb->id_barang, $matches)) {
                        $suffixNum = (int)$matches[1];
                        if ($suffixNum > $maxSuffix) {
                            $maxSuffix = $suffixNum;
                        }
                    }
                }

                $newIdBarang = $baseId . '-' . ($maxSuffix + 1);

                // Create a new batch copying attributes from the original selected item
                $targetBarang = Barang::create([
                    'id_barang' => $newIdBarang,
                    'nama_barang' => $selectedBarang->nama_barang,
                    'satuan' => $selectedBarang->satuan,
                    'harga_satuan' => $selectedBarang->harga_satuan, // Selling price
                    'harga_beli' => $hargaBeli,
                    'gambar_barang' => $selectedBarang->gambar_barang,
                    'stok_barang' => 0,
                    'is_hidden' => false,
                ]);
            } else {
                $targetBarang->update(['is_hidden' => false]);
            }

            // Hide all other batches under the same base ID
            Barang::where(function($q) use ($baseId) {
                $q->where('id_barang', $baseId)
                  ->orWhere('id_barang', 'like', $baseId . '-%');
            })->where('id_barang', '!=', $targetBarang->id_barang)
              ->update(['is_hidden' => true]);

            $idBarang = $targetBarang->id_barang;
        }

        $jumlah = $hargaBeli * $request->quantity;

        DetailFaktur::create([
            'id_faktur' => $id,
            'id_barang' => $idBarang,
            'quantity' => $request->quantity,
            'jumlah' => $jumlah,
        ]);

        // Adjust stock (purchases increase stock)
        $barang = Barang::findOrFail($idBarang);
        $barang->increment('stok_barang', $request->quantity);
        $faktur->recalculateTotal();

        return redirect()->route('admin.faktur.detail', $id)->with('success', 'Detail berhasil ditambahkan.');
    }

    public function detailEdit(int $fakturId, string $barangId)
    {
        $faktur = Faktur::findOrFail($fakturId);
        $detail = DetailFaktur::where('id_faktur', $fakturId)->where('id_barang', $barangId)->firstOrFail();
        $barang = Barang::orderBy('nama_barang')->get();
        return view('admin.faktur.detail-edit', compact('faktur', 'detail', 'barang'));
    }

    public function detailUpdate(Request $request, int $fakturId, string $barangId)
    {
        $faktur = Faktur::findOrFail($fakturId);
        $detail = DetailFaktur::where('id_faktur', $fakturId)->where('id_barang', $barangId)->firstOrFail();
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
        ]);

        $hargaBeli = (float) $request->harga_beli;
        $oldQty = $detail->quantity;
        $newQty = $request->quantity;

        // Decrement stock from the old batch
        $oldBarang = Barang::findOrFail($barangId);
        $oldBarang->decrement('stok_barang', $oldQty);

        // Extract base ID (remove any -digit suffix at the end)
        $baseId = preg_replace('/-\d+$/', '', $barangId);

        // Find all existing batches of this product
        $existingBarangs = Barang::where('id_barang', $baseId)
            ->orWhere('id_barang', 'like', $baseId . '-%')
            ->get();

        // Check if there is an existing batch with the same harga_beli
        $targetBarang = null;
        foreach ($existingBarangs as $eb) {
            if (abs((float)$eb->harga_beli - $hargaBeli) < 0.01) {
                $targetBarang = $eb;
                break;
            }
        }

        if (!$targetBarang) {
            // Determine max suffix number
            $maxSuffix = 0;
            foreach ($existingBarangs as $eb) {
                if (preg_match('/-(\d+)$/', $eb->id_barang, $matches)) {
                    $suffixNum = (int)$matches[1];
                    if ($suffixNum > $maxSuffix) {
                        $maxSuffix = $suffixNum;
                    }
                }
            }

            $newIdBarang = $baseId . '-' . ($maxSuffix + 1);

            // Create a new batch copying attributes from the old batch item
            $targetBarang = Barang::create([
                'id_barang' => $newIdBarang,
                'nama_barang' => $oldBarang->nama_barang,
                'satuan' => $oldBarang->satuan,
                'harga_satuan' => $oldBarang->harga_satuan, // Selling price
                'harga_beli' => $hargaBeli,
                'gambar_barang' => $oldBarang->gambar_barang,
                'stok_barang' => 0,
                'is_hidden' => false,
            ]);
        } else {
            $targetBarang->update(['is_hidden' => false]);
        }

        // Hide all other batches under the same base ID
        Barang::where(function($q) use ($baseId) {
            $q->where('id_barang', $baseId)
              ->orWhere('id_barang', 'like', $baseId . '-%');
        })->where('id_barang', '!=', $targetBarang->id_barang)
          ->update(['is_hidden' => true]);

        // Increment stock on the target batch
        $targetBarang->increment('stok_barang', $newQty);

        $jumlah = $hargaBeli * $newQty;

        // Update detail
        $detail->update([
            'id_barang' => $targetBarang->id_barang,
            'quantity' => $newQty,
            'jumlah' => $jumlah
        ]);

        $faktur->recalculateTotal();

        return redirect()->route('admin.faktur.detail', $fakturId)->with('success', 'Detail berhasil diubah.');
    }

    public function detailDestroy(int $fakturId, string $barangId)
    {
        $detail = DetailFaktur::where('id_faktur', $fakturId)->where('id_barang', $barangId)->firstOrFail();
        $barang = Barang::findOrFail($barangId);

        $barang->decrement('stok_barang', $detail->quantity);
        $detail->delete();

        $faktur = Faktur::findOrFail($fakturId);
        $faktur->recalculateTotal();

        return redirect()->route('admin.faktur.detail', $fakturId)->with('success', 'Detail berhasil dihapus.');
    }

    public function cetak(int $id)
    {
        $faktur = Faktur::with(['supplier', 'petugas'])->findOrFail($id);
        $details = DetailFaktur::with('barang')->where('id_faktur', $id)->get();
        return view('admin.faktur.cetak', compact('faktur', 'details'));
    }
}
