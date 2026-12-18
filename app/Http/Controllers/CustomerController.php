<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Menampilkan data pelanggan dan total pesanannya
    public function index()
    {
        $customers = Customer::latest()->get();

        foreach ($customers as $customer) {
            $customer->total_pesanan = Order::where(
                'nama_pelanggan',
                $customer->nama_pelanggan
            )->count();
        }

        return view('admin.customers.index', compact('customers'));
    }

    // Menampilkan riwayat pesanan pelanggan
    public function orders(Customer $customer)
    {
        $orders = Order::where(
            'nama_pelanggan',
            $customer->nama_pelanggan
        )->oldest()->get();

        return view('admin.customers.orders', compact('customer', 'orders'));
    }

    // Form tambah pelanggan
    public function create()
    {
        return view('admin.customers.create');
    }

    // Menyimpan pelanggan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'email' => 'nullable|email',
            'nomor_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    // Form edit pelanggan
    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    // Memperbarui pelanggan
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'email' => 'nullable|email',
            'nomor_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil diperbarui!');
    }

    // Menghapus pelanggan
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil dihapus!');
    }
}