<x-app-layout>
    <div class="space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
                <p class="text-sm text-slate-500 mt-1">Vue d'ensemble de votre inventaire</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 hover:shadow-indigo-600/30 transition-all duration-200 active:scale-[0.97]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Nouveau produit
                </a>
                <a href="{{ route('movements.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-slate-700 text-sm font-medium rounded-xl border border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition-all duration-200 shadow-sm active:scale-[0.97]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5L7.5 3m0 0L12 7.5M7.5 3v13.5m13.5 0L16.5 21m0 0L12 16.5m4.5 4.5V7.5"/></svg>
                    Nouveau mouvement
                </a>
            </div>
        </div>

        <!-- Stats Cards Row -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Produits</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $productCount }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Fournisseurs</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $supplierCount }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="16" y1="8" x2="16" y2="8"/><line x1="8" y1="8" x2="8" y2="8"/><line x1="16" y1="16" x2="16" y2="16"/><line x1="8" y1="16" x2="8" y2="16"/><line x1="12" y1="12" x2="12" y2="12"/></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Mouvements</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $movementCount }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" x2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" x2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Stock Faible</p>
                        <p class="text-2xl font-bold {{ $lowStockCount > 0 ? 'text-red-500' : 'text-slate-900' }} mt-1">{{ $lowStockCount }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Grid: Charts + Stock Status -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Categories Chart -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-base font-semibold text-slate-900">Répartition par catégorie</h2>
                    <span class="text-xs text-slate-400 bg-slate-50 px-2.5 py-1 rounded-full font-medium">En stock</span>
                </div>

                <div class="flex flex-col items-center">
                    <div class="relative w-44 h-44">
                        <canvas id="categoriesChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-2xl font-bold text-slate-900">{{ $productCount }}</span>
                            <span class="text-[10px] text-slate-400 font-medium uppercase tracking-wide">Produits</span>
                        </div>
                    </div>

                    <div class="w-full mt-6 space-y-3">
                        @if(count($categoryLabels) > 0)
                            @foreach($categoryLabels as $index => $label)
                                <div class="flex items-center justify-between text-sm">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-3 h-3 rounded-full" style="background-color: {{ $categoryColors[$index] ?? '#cbd5e1' }}"></span>
                                        <span class="text-slate-600">{{ $label }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-slate-900">{{ $productCount > 0 ? round(($categoryData[$index] / $productCount) * 100) : 0 }}%</span>
                                        <div class="w-16 bg-slate-100 rounded-full h-1.5">
                                            <div class="h-1.5 rounded-full" style="width: {{ $productCount > 0 ? ($categoryData[$index] / $productCount) * 100 : 0 }}%; background-color: {{ $categoryColors[$index] ?? '#cbd5e1' }}"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-sm text-slate-500">Aucune catégorie de produit disponible.</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: 2 cards stacked -->
            <div class="lg:col-span-2 flex flex-col gap-6">

                <!-- Stock Movements Chart -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-base font-semibold text-slate-900">Mouvements de stock</h2>
                        <div class="flex items-center gap-4 text-xs">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-sm bg-indigo-500"></span>
                                <span class="text-slate-500 font-medium">Entrées</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-sm bg-orange-500"></span>
                                <span class="text-slate-500 font-medium">Sorties</span>
                            </div>
                        </div>
                    </div>
                    <div class="relative" style="height:200px">
                        <canvas id="movementsChart"></canvas>
                    </div>
                </div>

                <!-- Stock Status -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-base font-semibold text-slate-900">État du stock</h2>
                        <span class="text-xs text-slate-400 bg-slate-50 px-2.5 py-1 rounded-full font-medium">Tous produits</span>
                    </div>

                    @php
                        $criticalCount = $criticalStockCount;
                        $lowOnlyCount = max(0, $lowStockCount - $criticalCount);
                        $okCount = max(0, $productCount - $lowStockCount);
                        $okPercentage = $productCount > 0 ? round(($okCount / $productCount) * 100) : 0;
                        $lowPercentage = $productCount > 0 ? round(($lowOnlyCount / $productCount) * 100) : 0;
                        $critiquePercentage = $productCount > 0 ? round(($criticalCount / $productCount) * 100) : 0;
                    @endphp

                    <div class="flex flex-col lg:flex-row items-center gap-8">
                        <!-- Donut -->
                        <div class="relative w-28 h-28 shrink-0">
                            <canvas id="stockStatusChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-lg font-bold text-slate-900">{{ $okPercentage }}%</span>
                                <span class="text-[9px] text-slate-400 font-medium uppercase tracking-wide">OK</span>
                            </div>
                        </div>

                        <!-- Bars -->
                        <div class="flex-1 w-full space-y-4">
                            <div>
                                <div class="flex justify-between text-sm mb-1.5">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        <span class="text-slate-600 font-medium">OK</span>
                                    </div>
                                    <span class="font-semibold text-emerald-600">{{ $okCount }} produits</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                    <div class="bg-emerald-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $productCount > 0 ? ($okCount / $productCount) * 100 : 0 }}%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between text-sm mb-1.5">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                        <span class="text-slate-600 font-medium">Faible</span>
                                    </div>
                                    <span class="font-semibold text-amber-500">{{ $lowOnlyCount }} produits</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                    <div class="bg-amber-400 h-2.5 rounded-full transition-all duration-500" style="width: {{ $productCount > 0 ? ($lowOnlyCount / $productCount) * 100 : 0 }}%"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Categories Donut ---
            const ctxCat = document.getElementById('categoriesChart');
            if (ctxCat) {
                const categoryLabels = @json($categoryLabels);
                const categoryData = @json($categoryData);
                const categoryColors = @json($categoryColors);

                new Chart(ctxCat.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: categoryLabels,
                        datasets: [{
                            data: categoryData,
                            backgroundColor: categoryColors,
                            borderWidth: 0,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        cutout: '78%',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false }, tooltip: { enabled: true } }
                    }
                });
            }

            // --- Movements Bar ---
            const ctxMov = document.getElementById('movementsChart');
            if (ctxMov) {
                const movementLabels = @json($movementLabels);
                const movementInData = @json($movementInData);
                const movementOutData = @json($movementOutData);

                new Chart(ctxMov.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: movementLabels,
                        datasets: [{
                            label: 'Entrées',
                            data: movementInData,
                            backgroundColor: '#6366f1',
                            borderRadius: 6,
                            borderSkipped: false,
                            barPercentage: 0.55,
                            categoryPercentage: 0.8
                        }, {
                            label: 'Sorties',
                            data: movementOutData,
                            backgroundColor: '#f97316',
                            borderRadius: 6,
                            borderSkipped: false,
                            barPercentage: 0.55,
                            categoryPercentage: 0.8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { color: '#94a3b8', font: { size: 11 } },
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            // --- Stock Status Donut ---
            const ctxStock = document.getElementById('stockStatusChart');
            if (ctxStock) {
                const okP = {{ $okPercentage }};
                const faibleP = {{ $lowPercentage }};
                const critiqueP = {{ $critiquePercentage }};
                const remaining = Math.max(0, 100 - okP - faibleP - critiqueP);

                new Chart(ctxStock.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['OK', 'Faible', 'Critique'],
                        datasets: [{
                            data: [okP + remaining, faibleP, critiqueP],
                            backgroundColor: ['#10b981', '#fbbf24', '#f87171'],
                            borderWidth: 0,
                        }]
                    },
                    options: {
                        cutout: '72%',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } }
                    }
                });
            }
        });
    </script>
</x-app-layout>
