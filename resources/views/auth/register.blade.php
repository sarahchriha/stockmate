<x-guest-layout wide>
    <div class="bg-white w-full max-w-6xl mx-auto rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-12 min-h-[600px]">
        <div class="md:col-span-5 bg-[#0A2417] p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(212,175,55,0.15),transparent)] pointer-events-none"></div>
            <div class="absolute -bottom-10 -left-10 w-44 h-44 rounded-full border border-white/5 pointer-events-none"></div>

            <div class="flex items-center gap-3 relative z-10">
                <div class="h-8 w-8 rounded-lg bg-[#D4AF37] flex items-center justify-center shadow-md">
                    <span class="text-[#0A2417] font-bold text-sm pl-0.5">S</span>
                </div>
                <span class="text-sm font-bold uppercase tracking-widest">{{ config('app.name', 'StockMate') }}</span>
            </div>

            <div class="relative z-10 space-y-4">
                <span class="text-xs font-bold tracking-widest text-[#D4AF37] uppercase">Rejoignez l'excellence</span>
                <h2 class="text-3xl font-light leading-tight">Créez votre espace de <span class="font-bold text-white block">gestion sur mesure.</span></h2>
                <div class="w-12 h-[2px] bg-[#D4AF37] mt-6"></div>
            </div>

            <p class="text-[11px] text-emerald-400/40 relative z-10">&copy; {{ date('Y') }} {{ config('app.name') }}. Edition Intégrale.</p>
        </div>

        <div class="md:col-span-7 p-12 md:p-16 flex flex-col justify-center items-center bg-white">
            <div class="mb-8 text-center md:text-left w-full">
                <h3 class="text-2xl font-bold text-[#0A2417]">Inscription</h3>
                <p class="text-sm text-slate-400 mt-1">Créez votre compte pour débuter.</p>
            </div>

            <div class="w-full max-w-xl mx-auto">
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Nom</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                            class="w-full px-4 py-3.5 rounded-xl border @error('name') border-rose-500 @else border-slate-200 @enderror focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] bg-slate-50/50 outline-none transition-all text-sm text-[#0A2417]"
                            placeholder="John Doe">
                        @error('name')
                            <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Adresse Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                            class="w-full px-4 py-3.5 rounded-xl border @error('email') border-rose-500 @else border-slate-200 @enderror focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] bg-slate-50/50 outline-none transition-all text-sm text-[#0A2417]"
                            placeholder="nom@entreprise.com">
                        @error('email')
                            <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Mot de passe</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                class="w-full px-4 py-3.5 rounded-xl border @error('password') border-rose-500 @else border-slate-200 @enderror focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] bg-slate-50/50 outline-none transition-all text-sm text-[#0A2417]"
                                placeholder="••••••••">
                            @error('password')
                                <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Confirmer</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                class="w-full px-4 py-3.5 rounded-xl border border-slate-200 focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] bg-slate-50/50 outline-none transition-all text-sm text-[#0A2417]"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2 pt-2">
                        <button type="submit" class="w-full py-4 rounded-xl bg-[#0A2417] text-white font-semibold text-sm shadow-xl shadow-[#0A2417]/10 hover:bg-[#123A25] transition-all border border-transparent active:scale-[0.99]">
                            S'inscrire
                        </button>

                        <a href="{{ route('login') }}" class="inline-flex w-full justify-center py-4 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 font-semibold text-sm hover:bg-slate-100 transition-all">
                            Déjà inscrit ?
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
