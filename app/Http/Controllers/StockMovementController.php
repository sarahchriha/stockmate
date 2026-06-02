<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    // Affiche l'historique des mouvements
    public function index()
    {
        $movements = StockMovement::with('product')
            ->whereHas('product', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('movements.index', compact('movements'));
    }

    // Affiche le formulaire d'ajout
    public function create()
    {
        $products = auth()->user()->products()->get();
        return view('movements.create', compact('products'));
    }

    // Sauvegarde un mouvement et met à jour le stock
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'nullable|string|max:255',
        ]);

        $product = auth()->user()->products()->findOrFail($request->product_id);

        // Prevent negative stock on 'out'
        if ($request->type === 'out' && $product->stock < $request->quantity) {
            return redirect()->back()->withErrors(['quantity' => 'Stock insuffisant pour cette opération'])->withInput();
        }

        // Use DB transaction so both stock update and movement creation succeed together
        DB::transaction(function () use ($request, $product) {
            if ($request->type === 'in') {
                $product->increment('stock', $request->quantity);
            } else {
                $product->decrement('stock', $request->quantity);
            }

            StockMovement::create([
                'product_id' => $product->id,
                'type'       => $request->type,
                'quantity'   => $request->quantity,
                'reason'     => $request->reason,
            ]);
        });

        return redirect()->route('movements.index')
                         ->with('success', 'Mouvement enregistré !');
    }

    // Affiche un mouvement
    public function show(StockMovement $movement)
    {
        return view('movements.show', compact('movement'));
    }
}