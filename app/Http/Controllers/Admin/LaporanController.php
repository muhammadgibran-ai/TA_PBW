<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function labaRugi(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Subquery to calculate sales aggregates within optionally filtered date range
        $salesSubquery = DB::table('detail_nota as dn')
            ->select('dn.id_barang', 
                DB::raw('SUM(dn.banyaknya) as total_terjual'), 
                DB::raw('SUM(dn.jumlah) as total_penjualan')
            )
            ->join('nota as n', 'dn.id_nota', '=', 'n.id_nota')
            ->groupBy('dn.id_barang');

        if ($startDate) {
            $salesSubquery->where('n.tanggal_nota', '>=', $startDate);
        }
        if ($endDate) {
            $salesSubquery->where('n.tanggal_nota', '<=', $endDate);
        }

        // Main query left joins with the sales aggregates
        $report = DB::table('barang as b')
            ->select(
                'b.id_barang',
                'b.nama_barang',
                'b.satuan',
                'b.stok_barang',
                'b.harga_beli',
                'b.harga_satuan as harga_jual',
                DB::raw('COALESCE(s.total_terjual, 0) as total_terjual'),
                DB::raw('COALESCE(s.total_penjualan, 0) as total_penjualan')
            )
            ->leftJoinSub($salesSubquery, 's', 'b.id_barang', '=', 's.id_barang')
            ->orderBy('b.id_barang', 'desc')
            ->get();

        // Calculate global aggregates
        $totalSales = 0;
        $totalCost = 0;
        $totalProfit = 0;

        foreach ($report as $item) {
            $item->total_modal = $item->total_terjual * $item->harga_beli;
            $item->laba_bersih = $item->total_penjualan - $item->total_modal;

            $totalSales += $item->total_penjualan;
            $totalCost += $item->total_modal;
            $totalProfit += $item->laba_bersih;
        }

        return view('admin.laporan.laba-rugi', compact('report', 'startDate', 'endDate', 'totalSales', 'totalCost', 'totalProfit'));
    }
}
