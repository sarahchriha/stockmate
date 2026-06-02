<?php
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockMovementController;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockMovement;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::post('/chat', [ChatController::class, 'chat'])->middleware('auth')->name('chat.send');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $userId = auth()->id();

        $productCount = Product::where('user_id', $userId)->count();
        $supplierCount = Supplier::where('user_id', $userId)->count();
        $movementCount = StockMovement::whereHas('product', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->count();
        $lowStockCount = Product::where('user_id', $userId)->where('stock', '<', 5)->count();
        $criticalStockCount = Product::where('user_id', $userId)->where('stock', '<=', 2)->count();

        $categorySummary = Product::where('user_id', $userId)
            ->selectRaw("COALESCE(NULLIF(category, ''), 'Autres') as category, COUNT(*) as total")
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $topCategories = $categorySummary->take(5);
        $categoryLabels = $topCategories->pluck('category')->all();
        $categoryData = $topCategories->pluck('total')->all();
        $categoryColors = array_slice(['#3b82f6', '#f97316', '#14b8a6', '#6366f1', '#f59e0b'], 0, count($categoryLabels));

        $days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $days->push(Carbon::today()->subDays($i));
        }

        $movementStats = StockMovement::whereHas('product', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->whereBetween('created_at', [Carbon::today()->subDays(6)->startOfDay(), Carbon::today()->endOfDay()])
            ->selectRaw('DATE(created_at) as date, type, COUNT(*) as total')
            ->groupBy('date', 'type')
            ->get()
            ->groupBy('type')
            ->map(function ($items) {
                return $items->keyBy('date');
            });

        $movementLabels = $days->map(fn ($day) => $day->format('D'))->all();
        $movementInData = $days->map(fn ($day) => $movementStats->get('in', collect())->get($day->toDateString())->total ?? 0)->all();
        $movementOutData = $days->map(fn ($day) => $movementStats->get('out', collect())->get($day->toDateString())->total ?? 0)->all();

        return view('dashboard', compact(
            'productCount',
            'supplierCount',
            'movementCount',
            'lowStockCount',
            'criticalStockCount',
            'categoryLabels',
            'categoryData',
            'categoryColors',
            'movementLabels',
            'movementInData',
            'movementOutData'
        ));
    })->name('dashboard');

    Route::resource('products', ProductController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('movements', StockMovementController::class);
});

require __DIR__.'/auth.php';