<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <div>
            <a href="{{ route('suppliers.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Retour aux fournisseurs
            </a>
            <h1 class="text-2xl font-bold text-slate-900">{{ $supplier->name }}</h1>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Nom</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $supplier->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Email</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $supplier->email ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Téléphone</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $supplier->phone ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Produits associés</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $supplier->products_count ?? '0' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Adresse</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $supplier->address ?? 'Non renseignée' }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('suppliers.edit', $supplier) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all active:scale-[0.97]">Modifier</a>
            <a href="{{ route('suppliers.index') }}" class="px-4 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Retour</a>
        </div>
    </div>
</x-app-layout>
