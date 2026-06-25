<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        Pesanan::cancelExpiredOrders();

        $orders = Pesanan::where('id_user', Auth::id())
            ->orderByDesc('id_pesanan')
            ->get();

        return view('customer.pesanan.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $products = Barang::where('is_hidden', 0)->orderBy('nama_barang')->get();
        $selectedProduct = $request->query('id_barang', '');
        return view('customer.pesanan.create', compact('products', 'selectedProduct'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id_barang' => 'required|exists:barang,id_barang',
            'items.*.banyaknya' => 'required|integer|min:1',
            'catatan' => 'nullable|string',
            'bukti_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
        ]);

        $user = Auth::user();

        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
            $buktiPath = 'storage/' . $path;
        }

        DB::beginTransaction();
        try {
            // Validate stock availability using lockForUpdate to prevent race conditions
            foreach ($request->items as $item) {
                $barang = Barang::where('id_barang', $item['id_barang'])->lockForUpdate()->firstOrFail();
                if ($barang->stok_barang < $item['banyaknya']) {
                    throw new \Exception("Stok {$barang->nama_barang} tidak mencukupi. Tersedia: {$barang->stok_barang} {$barang->satuan}, diminta: {$item['banyaknya']}.");
                }
            }

            $status = $buktiPath ? 'Menunggu Konfirmasi' : 'Menunggu Pembayaran';

            $pesanan = Pesanan::create([
                'id_user' => $user->id_user,
                'id_customer' => $user->id_customer,
                'catatan' => $request->catatan,
                'bukti_pembayaran' => $buktiPath,
                'status' => $status,
                'total' => 0,
                'tanggal_pesanan' => now(),
            ]);

            $total = 0;
            foreach ($request->items as $item) {
                $barang = Barang::where('id_barang', $item['id_barang'])->lockForUpdate()->firstOrFail();
                $jumlah = $barang->harga_satuan * $item['banyaknya'];
                $total += $jumlah;

                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_barang' => $item['id_barang'],
                    'harga_satuan' => $barang->harga_satuan,
                    'banyaknya' => $item['banyaknya'],
                    'jumlah' => $jumlah,
                ]);

                // Kurangi stok langsung saat pesanan dibuat (real-time seperti e-commerce)
                $barang->decrement('stok_barang', $item['banyaknya']);
            }

            $pesanan->update(['total' => $total]);

            DB::commit();

            $msg = $buktiPath 
                ? 'Pesanan berhasil dikirim. Stok telah dikurangi. Tunggu konfirmasi admin.' 
                : 'Pesanan berhasil dibuat. Silakan lakukan pembayaran dalam waktu 30 menit untuk mengamankan pesanan Anda.';

            return redirect()->route('customer.pesanan.show', $pesanan->id_pesanan)
                ->with('success', $msg);
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(int $id)
    {
        Pesanan::cancelExpiredOrders();

        $pesanan = Pesanan::where('id_pesanan', $id)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        $details = DetailPesanan::with('barang')
            ->where('id_pesanan', $id)
            ->get();

        return view('customer.pesanan.show', compact('pesanan', 'details'));
    }

    public function uploadBukti(Request $request, int $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
        ]);

        $pesanan = Pesanan::where('id_pesanan', $id)
            ->where('id_user', Auth::id())
            ->where('status', 'Menunggu Pembayaran')
            ->firstOrFail();

        // Check if expired
        if (strtotime($pesanan->tanggal_pesanan) < strtotime('-15 minutes')) {
            Pesanan::cancelExpiredOrders();
            return redirect()->route('customer.pesanan.show', $id)
                ->with('error', 'Batas waktu pembayaran pesanan ini telah habis dan pesanan telah dibatalkan.');
        }

        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
            $buktiPath = 'storage/' . $path;

            $pesanan->update([
                'bukti_pembayaran' => $buktiPath,
                'status' => 'Menunggu Konfirmasi',
            ]);

            return redirect()->route('customer.pesanan.show', $id)
                ->with('success', 'Bukti pembayaran berhasil diunggah. Tunggu konfirmasi admin.');
        }

        return back()->with('error', 'Gagal mengunggah bukti pembayaran.');
    }
}
