<?php

namespace App\Http\Controllers;

use App\Models\MaterialPurchase;
use App\Models\RawMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialPurchaseController extends Controller
{
    public function index()
    {
        $purchases = MaterialPurchase::with('rawMaterial')
            ->latest('tanggal_pembelian')
            ->latest()
            ->get();

        return view('admin.material_purchases.index', compact('purchases'));
    }

    public function create()
    {
        $rawMaterials = RawMaterial::orderBy('nama_bahan')->get();

        return view(
            'admin.material_purchases.create',
            compact('rawMaterials')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
            'jumlah' => 'required|numeric|gt:0',
            'harga_total' => 'required|numeric|gt:0',
            'tanggal_pembelian' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $material = RawMaterial::where(
                'id',
                $validated['raw_material_id']
            )->lockForUpdate()->firstOrFail();

            MaterialPurchase::create($validated);

            $material->increment('stok', $validated['jumlah']);
        });

        return redirect()
            ->route('material-purchases.index')
            ->with('success', 'Pembelian berhasil disimpan dan stok bahan baku berhasil ditambahkan!');
    }
}