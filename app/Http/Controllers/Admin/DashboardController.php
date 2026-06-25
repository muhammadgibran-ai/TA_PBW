<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Customer;
use App\Models\Petugas;
use App\Models\Supplier;
use App\Models\Nota;
use App\Models\Faktur;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $counts = [
            'barang' => Barang::count(),
            'customer' => Customer::count(),
            'petugas' => Petugas::count(),
            'supplier' => Supplier::count(),
            'nota' => Nota::count(),
            'faktur' => Faktur::count(),
            'pesanan' => Pesanan::where('admin_hidden', 0)->count(),
        ];

        $lowStockLimit = 10;
        $lowStockItems = Barang::where('stok_barang', '<=', $lowStockLimit)
            ->orderBy('stok_barang')->orderBy('nama_barang')
            ->limit(5)->get();

        $lowStockCount = Barang::where('stok_barang', '<=', $lowStockLimit)->count();

        $fastMovingItems = DB::table('detail_nota')
            ->join('barang', 'detail_nota.id_barang', '=', 'barang.id_barang')
            ->select('barang.id_barang', 'barang.nama_barang', 'barang.satuan',
                DB::raw('SUM(detail_nota.banyaknya) AS total_terjual'),
                DB::raw('SUM(detail_nota.jumlah) AS total_penjualan'))
            ->groupBy('barang.id_barang', 'barang.nama_barang', 'barang.satuan')
            ->orderByDesc('total_terjual')->orderByDesc('total_penjualan')
            ->limit(5)->get();

        $topSold = $fastMovingItems->max('total_terjual') ?: 0;

        $todaySales = Nota::whereDate('tanggal_nota', today())->sum('total');
        $todayTransactionCount = Nota::whereDate('tanggal_nota', today())->count();

        $estimatedProfit = DB::select("SELECT COALESCE(SUM(detail_nota.jumlah - (detail_nota.banyaknya * COALESCE(hpp.avg_hpp, barang.harga_satuan * 0.8))), 0) AS laba_estimasi
            FROM detail_nota
            INNER JOIN nota ON detail_nota.id_nota = nota.id_nota
            INNER JOIN barang ON detail_nota.id_barang = barang.id_barang
            LEFT JOIN (
                SELECT id_barang, SUM(jumlah) / NULLIF(SUM(quantity), 0) AS avg_hpp
                FROM detail_faktur GROUP BY id_barang
            ) AS hpp ON detail_nota.id_barang = hpp.id_barang
            WHERE nota.tanggal_nota = CURDATE()")[0]->laba_estimasi ?? 0;

        // Year filter for chart
        $availableYears = collect(DB::select("SELECT DISTINCT YEAR(tanggal_nota) AS tahun FROM nota
            UNION SELECT DISTINCT YEAR(tanggal_faktur) AS tahun FROM faktur
            ORDER BY tahun DESC"))->pluck('tahun')->filter()->map(fn($v) => (int)$v)->values();

        if ($availableYears->isEmpty()) {
            $availableYears = collect([(int) date('Y')]);
        }

        $selectedYear = (int) ($request->query('tahun', $availableYears->first()));
        if (!$availableYears->contains($selectedYear)) {
            $selectedYear = $availableYears->first();
        }

        $monthlySales = array_fill(1, 12, 0.0);
        $monthlyTransactions = array_fill(1, 12, 0);
        $monthlyProfit = array_fill(1, 12, 0.0);

        $monthlySalesData = DB::select("SELECT MONTH(tanggal_nota) AS bulan,
            COALESCE(SUM(total), 0) AS total_penjualan, COUNT(*) AS total_transaksi
            FROM nota WHERE YEAR(tanggal_nota) = ? GROUP BY MONTH(tanggal_nota)", [$selectedYear]);

        foreach ($monthlySalesData as $row) {
            $monthlySales[(int) $row->bulan] = (float) $row->total_penjualan;
            $monthlyTransactions[(int) $row->bulan] = (int) $row->total_transaksi;
        }

        $monthlyProfitData = DB::select("SELECT MONTH(nota.tanggal_nota) AS bulan,
            COALESCE(SUM(detail_nota.jumlah - (detail_nota.banyaknya * COALESCE(hpp.avg_hpp, barang.harga_satuan * 0.8))), 0) AS laba_estimasi
            FROM detail_nota
            INNER JOIN nota ON detail_nota.id_nota = nota.id_nota
            INNER JOIN barang ON detail_nota.id_barang = barang.id_barang
            LEFT JOIN (
                SELECT id_barang, SUM(jumlah) / NULLIF(SUM(quantity), 0) AS avg_hpp
                FROM detail_faktur GROUP BY id_barang
            ) AS hpp ON detail_nota.id_barang = hpp.id_barang
            WHERE YEAR(nota.tanggal_nota) = ?
            GROUP BY MONTH(nota.tanggal_nota)", [$selectedYear]);

        foreach ($monthlyProfitData as $row) {
            $monthlyProfit[(int) $row->bulan] = (float) $row->laba_estimasi;
        }

        return view('admin.dashboard', compact(
            'counts', 'lowStockItems', 'lowStockCount', 'lowStockLimit',
            'fastMovingItems', 'topSold',
            'todaySales', 'todayTransactionCount', 'estimatedProfit',
            'availableYears', 'selectedYear',
            'monthlySales', 'monthlyTransactions', 'monthlyProfit'
        ));
    }
}
