<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <div>
            <a href="{{ route('movements.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Retour aux mouvements
            </a>
            <h1 class="text-2xl font-bold text-slate-900">Détail du mouvement</h1>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Produit</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $movement->product->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Type</dt>
                    <dd class="mt-1">
                        @if ($movement->type === 'in')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-600">Entrée</span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-600">Sortie</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Quantité</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $movement->quantity }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Date</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $movement->created_at->format('d/m/Y H:i') }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Raison</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $movement->reason ?? 'Non spécifiée' }}</dd>
                </div>
            </dl>
        </div>

        <div>
            <a href="{{ route('movements.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Retour
            </a>
        </div>
    </div>
</x-app-layout>
