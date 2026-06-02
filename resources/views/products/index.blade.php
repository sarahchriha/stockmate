<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Produits</h1>
                <p class="text-sm text-slate-500 mt-1">{{ count($products) }} produit(s) dans l'inventaire</p>
            </div>
            <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all duration-200 active:scale-[0.97]">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Ajouter un produit
            </a>
        </div>

        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-medium">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="text-left py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Nom</th>
                            <th class="text-left py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Fournisseur</th>
                            <th class="text-center py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Stock</th>
                            <th class="text-right py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Prix</th>
                            <th class="text-right py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($products as $product)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-3.5 px-5">
                                    <div>
                                        <span class="font-medium text-slate-900">{{ $product->name }}</span>
                                        @if($product->category)
                                            <span class="text-xs text-slate-400 ml-2">({{ $product->category }})</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-5 text-slate-600">{{ $product->supplier?->name ?? '—' }}</td>
                                <td class="py-3.5 px-5 text-center">
                                    @if($product->stock <= 5)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-600">{{ $product->stock }} <span class="text-red-400">unités</span></span>
                                    @elseif($product->stock <= 10)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-600">{{ $product->stock }} <span class="text-amber-400">unités</span></span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-600">{{ $product->stock }} <span class="text-emerald-400">unités</span></span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-right font-medium text-slate-900">{{ number_format($product->price, 2) }} €</td>
                                <td class="py-3.5 px-5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('products.show', $product) }}" class="px-3 py-1.5 text-xs font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors">Voir</a>
                                        <a href="{{ route('products.edit', $product) }}" class="px-3 py-1.5 text-xs font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors">Modifier</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                    <p class="text-sm font-medium">Aucun produit</p>
                                    <p class="text-xs mt-1">Commencez par ajouter un produit.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
