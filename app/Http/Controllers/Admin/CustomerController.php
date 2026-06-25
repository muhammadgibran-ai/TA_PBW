<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderByDesc('id_customer')->paginate(5);
        return view('admin.customer.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_customer' => 'required|string|max:50|unique:customer,id_customer',
            'nama_customer' => 'required|string|max:255',
        ]);

        Customer::create($request->only(['id_customer', 'nama_customer']));
        return redirect()->route('admin.customer.index')->with('success', 'Customer berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.customer.edit', compact('customer'));
    }

    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);
        $request->validate(['nama_customer' => 'required|string|max:255']);
        $customer->update($request->only(['nama_customer']));
        return redirect()->route('admin.customer.index')->with('success', 'Customer berhasil diubah.');
    }

    public function destroy(string $id)
    {
        Customer::findOrFail($id)->delete();
        return redirect()->route('admin.customer.index')->with('success', 'Customer berhasil dihapus.');
    }
}
