<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <div>
            <a href="{{ route('movements.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Retour aux mouvements
            </a>
            <h1 class="text-2xl font-bold text-slate-900">Nouveau mouvement</h1>
            <p class="text-sm text-slate-500 mt-1">Enregistrez une entrée ou sortie de stock.</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            @if ($errors->any())
                <div class="mb-5 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('movements.store') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="product_id" value="Produit" />
                    <select id="product_id" name="product_id" required class="mt-1.5 block w-full border-slate-200 rounded-xl text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Sélectionner...</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} (stock: {{ $product->stock }})</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('product_id')" class="mt-1" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="type" value="Type" />
                        <select id="type" name="type" class="mt-1.5 block w-full border-slate-200 rounded-xl text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="in" @selected(old('type') === 'in')>Entrée</option>
                            <option value="out" @selected(old('type') === 'out')>Sortie</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="quantity" value="Quantité" />
                        <x-text-input id="quantity" name="quantity" type="number" min="1" class="mt-1.5 block w-full" :value="old('quantity', 1)" required />
                        <x-input-error :messages="$errors->get('quantity')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <x-input-label for="reason" value="Raison (optionnelle)" />
                    <x-text-input id="reason" name="reason" type="text" class="mt-1.5 block w-full" :value="old('reason')" placeholder="Ex: Réapprovisionnement fournisseur" />
                    <x-input-error :messages="$errors->get('reason')" class="mt-1" />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition-all active:scale-[0.97]">Enregistrer</button>
                    <a href="{{ route('movements.index') }}" class="px-6 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
