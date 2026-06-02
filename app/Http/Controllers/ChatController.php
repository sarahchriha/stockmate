<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['reply' => 'Authentification requise pour utiliser l assistant.'], 403);
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message = trim($request->input('message'));
        $apiKey  = env('OPENROUTER_API_KEY');

        if (!$apiKey) {
            return response()->json(['reply' => 'Missing OPENROUTER_API_KEY in .env file.'], 500);
        }

        $prompt = $this->buildPrompt($message);

        try {
            $response = Http::timeout(30)
                ->withoutVerifying()
                ->withHeaders([
                    'Authorization'           => 'Bearer ' . $apiKey,
                    'Content-Type'            => 'application/json',
                    'HTTP-Referer'            => config('app.url'),
                    'X-Title'                => config('app.name'),
                ])
                ->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model'    => 'openai/gpt-4o-mini',
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'temperature' => 0.7,
                    'max_tokens'  => 500,
                ]);

        } catch (\Throwable $e) {
            Log::error('OpenRouter request exception', ['error' => $e->getMessage()]);
            return response()->json(['reply' => 'Chat service unavailable: ' . $e->getMessage()], 503);
        }

        if ($response->failed()) {
            Log::error('OpenRouter API failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            return response()->json([
                'reply' => 'AI service error (' . $response->status() . '). Please try again later.'
            ], 500);
        }

        $answer = data_get($response->json(), 'choices.0.message.content');

        if (!$answer) {
            Log::error('Empty OpenRouter response', ['response' => $response->json()]);
            return response()->json(['reply' => 'AI returned an empty response.'], 500);
        }

        return response()->json(['reply' => trim($answer)]);
    }

    protected function buildPrompt(string $message): string
    {
        return implode("\n", [
            "You are StockMate AI, an intelligent inventory management assistant.",
            "Help users with questions about products, suppliers, stock levels, and inventory movements.",
            "Be concise and helpful. Answer based on the inventory data below.",
            "If the user asks something unrelated to inventory, politely redirect them.",
            "",
            "=== CURRENT INVENTORY DATA ===",
            "",
            "PRODUCTS:",
            $this->productSummary(),
            "",
            "SUPPLIERS:",
            $this->supplierSummary(),
            "",
            "RECENT STOCK MOVEMENTS:",
            $this->movementSummary(),
            "",
            "=== USER QUESTION ===",
            $message,
        ]);
    }

    protected function productSummary(): string
    {
        $products = Product::with('supplier')
            ->where('user_id', auth()->id())
            ->limit(20)
            ->get();

        if ($products->isEmpty()) {
            return 'No products available.';
        }

        return $products->map(function ($p) {
            return "- {$p->name} | stock={$p->stock} | price={$p->price}";
        })->implode("\n");
    }

    protected function supplierSummary(): string
    {
        $suppliers = Product::query()
            ->where('products.user_id', auth()->id())
            ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
            ->selectRaw('suppliers.name, COUNT(products.id) as total')
            ->groupBy('suppliers.name')
            ->get();

        if ($suppliers->isEmpty()) {
            return 'No suppliers available.';
        }

        return $suppliers->map(function ($s) {
            return "- {$s->name} | products={$s->total}";
        })->implode("\n");
    }

    protected function movementSummary(): string
    {
        $movements = StockMovement::with('product')
            ->whereHas('product', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->limit(10)
            ->get();

        if ($movements->isEmpty()) {
            return 'No recent stock movements.';
        }

        return $movements->map(function ($m) {
            $product = $m->product->name ?? 'unknown';
            return "- {$m->created_at->toDateString()} | {$m->type} {$m->quantity} | {$product} | {$m->reason}";
        })->implode("\n");
    }
}
