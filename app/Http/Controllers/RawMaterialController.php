<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\MaterialPurchase;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RawMaterialController extends Controller
{
    // MENAMPILKAN DAFTAR BAHAN BAKU
    public function index()
    {
        $rawMaterials = RawMaterial::orderBy('nama_bahan')->get();

        $totalMaterials = $rawMaterials->count();

        $totalSafe = $rawMaterials->where('status', 'Aman')->count();
        $totalLow = $rawMaterials->where('status', 'Menipis')->count();
        $totalEmpty = $rawMaterials->where('status', 'Habis')->count();

        return view('admin.raw_materials.index', compact(
            'rawMaterials',
            'totalMaterials',
            'totalSafe',
            'totalLow',
            'totalEmpty'
        ));
    }

    // FORM TAMBAH BAHAN BAKU
    public function create()
    {
        return view('admin.raw_materials.create');
    }

    // SIMPAN BAHAN BAKU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan' => [
                'required',
                'string',
                'max:255',
                'unique:raw_materials,nama_bahan'
            ],
            'kategori' => 'nullable|string|max:100',
            'stok' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:50',
            'stok_minimum' => 'required|numeric|min:0',
            'harga_beli' => 'nullable|numeric|min:0',
        ]);

        RawMaterial::create($validated);

        return redirect()
            ->route('raw-materials.index')
            ->with('success', 'Bahan baku berhasil ditambahkan!');
    }

    // FORM EDIT BAHAN BAKU
    public function edit(RawMaterial $raw_material)
    {
    return view('admin.raw_materials.edit', [
        'rawMaterial' => $raw_material
    ]);
    }

    // UPDATE BAHAN BAKU
    public function update(Request $request, RawMaterial $raw_material)
    {
        $validated = $request->validate([
            'nama_bahan' => [
                'required',
                'string',
                'max:255',
                Rule::unique('raw_materials', 'nama_bahan')
                    ->ignore($raw_material->id)
            ],
            'kategori' => 'nullable|string|max:100',
            'stok' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:50',
            'stok_minimum' => 'required|numeric|min:0',
            'harga_beli' => 'nullable|numeric|min:0',
        ]);

        $raw_material->update($validated);

        return redirect()
            ->route('raw-materials.index')
            ->with('success', 'Bahan baku berhasil diperbarui!');
    }

    // HAPUS BAHAN BAKU
    public function destroy(RawMaterial $raw_material)
    {
        $hasPurchases = MaterialPurchase::where(
            'raw_material_id',
            $raw_material->id
        )->exists();

        if ($hasPurchases) {
            return redirect()
                ->route('raw-materials.index')
                ->with('error', 'Bahan baku tidak bisa dihapus karena memiliki riwayat pembelian.');
        }

        $raw_material->delete();

        return redirect()
            ->route('raw-materials.index')
            ->with('success', 'Bahan baku berhasil dihapus!');
    }
}