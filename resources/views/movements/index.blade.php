<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Mouvements de stock</h1>
                <p class="text-sm text-slate-500 mt-1">{{ count($movements) }} mouvement(s)</p>
            </div>
            <a href="{{ route('movements.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all active:scale-[0.97]">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Nouveau mouvement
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
                            <th class="text-left py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Produit</th>
                            <th class="text-left py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Type</th>
                            <th class="text-center py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Quantité</th>
                            <th class="text-left py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Raison</th>
                            <th class="text-left py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Date</th>
                            <th class="text-right py-3.5 px-5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($movements as $movement)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-3.5 px-5 font-medium text-slate-900">{{ $movement->product->name ?? '—' }}</td>
                                <td class="py-3.5 px-5">
                                    @if ($movement->type === 'in')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-600">Entrée</span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-600">Sortie</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-center font-semibold text-slate-900">{{ $movement->quantity }}</td>
                                <td class="py-3.5 px-5 text-slate-500">{{ $movement->reason ?? '—' }}</td>
                                <td class="py-3.5 px-5 text-slate-500">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-3.5 px-5 text-right">
                                    <a href="{{ route('movements.show', $movement) }}" class="px-3 py-1.5 text-xs font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors">Voir</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path d="M13 17V9m0 0l-4 4m4-4l4 4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <p class="text-sm font-medium">Aucun mouvement</p>
                                    <p class="text-xs mt-1">Enregistrez une entrée ou sortie de stock.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
