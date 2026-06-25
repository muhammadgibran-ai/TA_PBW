<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        if (!$user || !$user->isCustomer()) {
            return redirect()->route('login');
        }

        // Ensure customer profile exists
        if (empty($user->id_customer)) {
            $name = trim($user->nama_lengkap) ?: trim($user->username) ?: 'Pelanggan';
            $customer = Customer::where('nama_customer', $name)->first();

            if ($customer && trim($customer->id_customer) !== '') {
                $idCustomer = $customer->id_customer;
            } else {
                $maxId = Customer::whereRaw("id_customer REGEXP '^[0-9]+$'")
                    ->selectRaw('COALESCE(MAX(CAST(id_customer AS UNSIGNED)), 1000) + 1 AS next_id')
                    ->value('next_id') ?? 1001;
                $idCustomer = (string) $maxId;

                if ($customer) {
                    $customer->update(['id_customer' => $idCustomer]);
                } else {
                    Customer::create(['id_customer' => $idCustomer, 'nama_customer' => $name]);
                }
            }

            $user->update(['id_customer' => $idCustomer]);
        }

        return $next($request);
    }
}
