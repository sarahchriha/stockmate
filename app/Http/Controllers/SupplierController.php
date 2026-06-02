<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Affiche la liste des fournisseurs
    public function index()
    {
        $suppliers = auth()->user()->suppliers()->withCount('products')->latest()->get();
        return view('suppliers.index', compact('suppliers'));
    }

    // Affiche le formulaire d'ajout
    public function create()
    {
        return view('suppliers.create');
    }

    // Sauvegarde un nouveau fournisseur
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        auth()->user()->suppliers()->create($request->all());
        return redirect()->route('suppliers.index')
                         ->with('success', 'Fournisseur ajouté avec succès !');
    }

    // Affiche le formulaire de modification
    public function edit(Supplier $supplier)
    {
        abort_if($supplier->user_id !== auth()->id(), 403);
        return view('suppliers.edit', compact('supplier'));
    }

    // Affiche un fournisseur
    public function show(Supplier $supplier)
    {
        abort_if($supplier->user_id !== auth()->id(), 403);
        return view('suppliers.show', compact('supplier'));
    }

    // Met à jour un fournisseur
    public function update(Request $request, Supplier $supplier)
    {
        abort_if($supplier->user_id !== auth()->id(), 403);
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $supplier->update($request->all());
        return redirect()->route('suppliers.index')
                         ->with('success', 'Fournisseur modifié avec succès !');
    }

    // Supprime un fournisseur
    public function destroy(Supplier $supplier)
    {
        abort_if($supplier->user_id !== auth()->id(), 403);
        $supplier->delete();
        return redirect()->route('suppliers.index')
                         ->with('success', 'Fournisseur supprimé !');
    }
}