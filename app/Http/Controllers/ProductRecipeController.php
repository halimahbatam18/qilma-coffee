<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductRecipe;
use App\Models\RawMaterial;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductRecipeController extends Controller
{
    // =====================================
    // MENAMPILKAN DAFTAR RESEP
    // =====================================

    public function index()
    {
        $recipes = ProductRecipe::with([
            'product',
            'rawMaterial'
        ])->latest()->get();

        $totalRecipes = ProductRecipe::count();

        $totalProducts = ProductRecipe::distinct('product_id')
            ->count('product_id');

        return view('admin.product_recipes.index', compact(
            'recipes',
            'totalRecipes',
            'totalProducts'
        ));
    }

    // =====================================
    // FORM TAMBAH RESEP
    // =====================================

    public function create()
    {
        $products = Product::orderBy('nama_produk')->get();

        $rawMaterials = RawMaterial::orderBy('nama_bahan')->get();

        return view('admin.product_recipes.create', compact(
            'products',
            'rawMaterials'
        ));
    }

    // =====================================
    // SIMPAN RESEP BARU
    // =====================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',

            'raw_material_ids' => 'required|array|min:1',

            'raw_material_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:raw_materials,id',
                Rule::unique('product_recipes', 'raw_material_id')
                    ->where('product_id', $request->input('product_id')),
            ],

            'jumlahs' => 'required|array|min:1',

            'jumlahs.*' => 'required|numeric|gt:0',

        ], [
            'raw_material_ids.*.distinct' =>
                'Bahan baku yang sama tidak boleh dipilih dua kali.',

            'raw_material_ids.*.unique' =>
                'Bahan baku tersebut sudah terdaftar dalam resep produk ini.',
        ]);

        if (
            count($validated['raw_material_ids']) !==
            count($validated['jumlahs'])
        ) {
            throw ValidationException::withMessages([
                'jumlahs' => 'Jumlah bahan dan kebutuhan tidak sesuai.',
            ]);
        }

        DB::transaction(function () use ($validated) {

            foreach ($validated['raw_material_ids'] as $index => $materialId) {

                ProductRecipe::create([
                    'product_id' => $validated['product_id'],
                    'raw_material_id' => $materialId,
                    'jumlah' => $validated['jumlahs'][$index],
                ]);
            }
        });

        return redirect()
            ->route('product-recipes.index')
            ->with('success', 'Semua komposisi resep berhasil disimpan!');
    }

    // =====================================
    // FORM EDIT RESEP
    // =====================================

    public function edit(ProductRecipe $product_recipe)
    {
        $products = Product::orderBy('nama_produk')->get();

        $rawMaterials = RawMaterial::orderBy('nama_bahan')->get();

        $recipe = $product_recipe->load([
            'product',
            'rawMaterial'
        ]);

        return view('admin.product_recipes.edit', compact(
            'recipe',
            'products',
            'rawMaterials'
        ));
    }

    // =====================================
    // UPDATE RESEP
    // =====================================

    public function update(
        Request $request,
        ProductRecipe $product_recipe
    ) {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',

            'raw_material_id' => [
                'required',
                'exists:raw_materials,id',
                Rule::unique('product_recipes', 'raw_material_id')
                    ->where('product_id', $request->input('product_id'))
                    ->ignore($product_recipe->id),
            ],

            'jumlah' => 'required|numeric|gt:0',

        ], [
            'raw_material_id.unique' =>
                'Bahan baku tersebut sudah ada dalam resep produk ini.',
        ]);

        $product_recipe->update($validated);

        return redirect()
            ->route('product-recipes.index')
            ->with('success', 'Resep produk berhasil diperbarui!');
    }

    // =====================================
    // HAPUS RESEP
    // =====================================

    public function destroy(ProductRecipe $product_recipe)
    {
        $product_recipe->delete();

        return redirect()
            ->route('product-recipes.index')
            ->with('success', 'Resep produk berhasil dihapus!');
    }

    // =====================================
    // DETAIL RESEP
    // =====================================

    public function show(ProductRecipe $product_recipe)
    {
        return redirect()->route('product-recipes.index');
    }
}