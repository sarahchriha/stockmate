<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Fournisseurs</h1>
                <p class="text-sm text-slate-500 mt-1">{{ count($suppliers) }} fournisseur(s)</p>
            </div>
            <a href="{{ route('suppliers.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all active:scale-[0.97]">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Nouveau fournisseur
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
                            <th class="text-left py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Email</th>
                            <th class="text-left py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Téléphone</th>
                            <th class="text-center py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Produits</th>
                            <th class="text-right py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($suppliers as $supplier)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-3.5 px-5 font-medium text-slate-900">{{ $supplier->name }}</td>
                                <td class="py-3.5 px-5 text-slate-600">{{ $supplier->email ?? '—' }}</td>
                                <td class="py-3.5 px-5 text-slate-600">{{ $supplier->phone ?? '—' }}</td>
                                <td class="py-3.5 px-5 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-600">{{ $supplier->products_count }} produit(s)</span>
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('suppliers.show', $supplier) }}" class="px-3 py-1.5 text-xs font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors">Voir</a>
                                        <a href="{{ route('suppliers.edit', $supplier) }}" class="px-3 py-1.5 text-xs font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors">Modifier</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="16" y1="8" x2="16" y2="8"/><line x1="8" y1="8" x2="8" y2="8"/><line x1="16" y1="16" x2="16" y2="16"/><line x1="8" y1="16" x2="8" y2="16"/></svg>
                                    <p class="text-sm font-medium">Aucun fournisseur</p>
                                    <p class="text-xs mt-1">Ajoutez votre premier fournisseur.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
