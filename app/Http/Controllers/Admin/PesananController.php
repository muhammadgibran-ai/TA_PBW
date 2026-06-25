<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Nota;
use App\Models\DetailNota;
use App\Models\Barang;
use App\Models\Petugas;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        Pesanan::cancelExpiredOrders();

        $pesanan = Pesanan::with(['user', 'customer'])
            ->where('admin_hidden', 0)
            ->orderByDesc('id_pesanan')
            ->paginate(5);
        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function show(int $id)
    {
        $pesanan = Pesanan::with(['user', 'customer'])->findOrFail($id);
        $details = DetailPesanan::with('barang')->where('id_pesanan', $id)->get();
        $petugasList = Petugas::orderBy('id_petugas')->get();
        $nextNotaId = (Nota::max('id_nota') ?? 0) + 1;

        $allowedStatus = ['Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'];

        return view('admin.pesanan.show', compact('pesanan', 'details', 'petugasList', 'nextNotaId', 'allowedStatus'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $allowedStatus = ['Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'];

        $request->validate(['status' => 'required|in:' . implode(',', $allowedStatus)]);

        $oldStatus = $pesanan->status;
        $newStatus = $request->status;

        // Kembalikan stok jika pesanan dibatalkan (dan sebelumnya belum dibatalkan)
        if ($newStatus === 'Dibatalkan' && $oldStatus !== 'Dibatalkan') {
            $details = DetailPesanan::where('id_pesanan', $id)->get();
            foreach ($details as $detail) {
                Barang::where('id_barang', $detail->id_barang)
                    ->increment('stok_barang', $detail->banyaknya);
            }
        }

        // Kurangi stok kembali jika pesanan di-un-cancel (dari Dibatalkan ke status lain)
        if ($oldStatus === 'Dibatalkan' && $newStatus !== 'Dibatalkan') {
            $details = DetailPesanan::where('id_pesanan', $id)->get();
            foreach ($details as $detail) {
                $barang = Barang::where('id_barang', $detail->id_barang)->first();
                if ($barang && $barang->stok_barang < $detail->banyaknya) {
                    return back()->with('error', "Stok {$barang->nama_barang} tidak cukup untuk mengaktifkan kembali pesanan ini.");
                }
            }
            foreach ($details as $detail) {
                Barang::where('id_barang', $detail->id_barang)
                    ->decrement('stok_barang', $detail->banyaknya);
            }
        }

        $pesanan->update(['status' => $newStatus]);

        return redirect()->route('admin.pesanan.show', $id)->with('success', 'Status berhasil diupdate.');
    }

    public function convertToNota(Request $request, int $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->id_nota) {
            return redirect()->route('admin.nota.detail', $pesanan->id_nota);
        }

        $request->validate(['id_petugas' => 'required|exists:petugas,id_petugas']);

        $details = DetailPesanan::where('id_pesanan', $id)->get();
        if ($details->isEmpty()) {
            return back()->with('error', 'Detail pesanan masih kosong.');
        }

        // Ensure customer
        $idCustomer = $pesanan->id_customer;
        if (empty($idCustomer)) {
            $user = $pesanan->user;
            if ($user) {
                $name = trim($user->nama_lengkap) ?: 'Pelanggan';
                $customer = Customer::where('nama_customer', $name)->first();
                if (!$customer) {
                    $maxId = Customer::whereRaw("id_customer REGEXP '^[0-9]+$'")
                        ->selectRaw('COALESCE(MAX(CAST(id_customer AS UNSIGNED)), 1000) + 1 AS next_id')
                        ->value('next_id') ?? 1001;
                    $customer = Customer::create(['id_customer' => (string) $maxId, 'nama_customer' => $name]);
                }
                $idCustomer = $customer->id_customer;
                $pesanan->update(['id_customer' => $idCustomer]);
            }
        }

        if (empty($idCustomer)) {
            return back()->with('error', 'Customer untuk pesanan ini belum valid.');
        }

        DB::beginTransaction();
        try {
            $idNota = (Nota::max('id_nota') ?? 0) + 1;

            $nota = Nota::create([
                'id_nota' => $idNota,
                'tanggal_nota' => now()->format('Y-m-d'),
                'total' => $pesanan->total,
                'id_petugas' => $request->id_petugas,
                'id_customer' => $idCustomer,
            ]);

            foreach ($details as $detail) {
                DetailNota::create([
                    'id_nota' => $idNota,
                    'id_barang' => $detail->id_barang,
                    'jumlah' => $detail->jumlah,
                    'banyaknya' => $detail->banyaknya,
                ]);
                // Stok sudah dikurangi saat pesanan dibuat, tidak perlu dikurangi lagi
            }

            $nota->recalculateTotal();
            $pesanan->update(['id_nota' => $idNota, 'status' => 'Selesai']);

            DB::commit();
            return redirect()->route('admin.nota.detail', $idNota)->with('success', 'Pesanan berhasil dijadikan nota.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Pesanan gagal dijadikan nota.');
        }
    }

    public function clean(Request $request, int $id)
    {
        Pesanan::where('id_pesanan', $id)->update(['admin_hidden' => 1]);
        return redirect()->route('admin.pesanan.index')->with('success', 'Pesanan berhasil dibersihkan.');
    }
}
