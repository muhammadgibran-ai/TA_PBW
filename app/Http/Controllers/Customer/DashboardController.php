<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $summary = Pesanan::where('id_user', $user->id_user)
            ->selectRaw("COUNT(*) as total, SUM(status = 'Menunggu Konfirmasi') as menunggu, SUM(status = 'Selesai') as selesai")
            ->first();

        $latestOrders = Pesanan::where('id_user', $user->id_user)
            ->orderByDesc('id_pesanan')
            ->limit(5)
            ->get();

        return view('customer.dashboard', compact('user', 'summary', 'latestOrders'));
    }
}
