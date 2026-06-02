<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // Affiche la liste des produits
    public function index()
    {
        $products = auth()->user()->products()->with('supplier')->latest()->get();
        return view('products.index', compact('products'));
    }

    // Affiche le formulaire d'ajout
    public function create()
    {
        $suppliers = auth()->user()->suppliers()->get();
        return view('products.create', compact('suppliers'));
    }

    // Sauvegarde un nouveau produit
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'nullable|string|max:255',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'supplier_id' => [
                'nullable',
                Rule::exists('suppliers', 'id')->where('user_id', auth()->id()),
            ],
        ]);

        auth()->user()->products()->create($data);
        return redirect()->route('products.index')
                         ->with('success', 'Produit ajouté avec succès !');
    }

    // Affiche le formulaire de modification
    public function edit(Product $product)
    {
        abort_if($product->user_id !== auth()->id(), 403);

        $suppliers = auth()->user()->suppliers()->get();
        return view('products.edit', compact('product', 'suppliers'));
    }

    // Affiche un produit
    public function show(Product $product)
    {
        abort_if($product->user_id !== auth()->id(), 403);
        return view('products.show', compact('product'));
    }

    // Met à jour un produit
    public function update(Request $request, Product $product)
    {
        abort_if($product->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'nullable|string|max:255',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'supplier_id' => [
                'nullable',
                Rule::exists('suppliers', 'id')->where('user_id', auth()->id()),
            ],
        ]);

        $product->update($data);
        return redirect()->route('products.index')
                         ->with('success', 'Produit modifié avec succès !');
    }

    // Supprime un produit
    public function destroy(Product $product)
    {
        abort_if($product->user_id !== auth()->id(), 403);
        $product->delete();
        return redirect()->route('products.index')
                         ->with('success', 'Produit supprimé !');
    }
}