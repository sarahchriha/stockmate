<x-guest-layout wide>
    <div class="bg-white w-full max-w-6xl mx-auto rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-12 min-h-[600px]">
        
        <!-- Left Side: Identity & Elegance (Inspired by lines and dark overlay in image_e35428.jpg) -->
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
                <span class="text-xs font-bold tracking-widest text-[#D4AF37] uppercase">L'excellence opérationnelle</span>
                <h2 class="text-3xl font-light leading-tight">Pilotez vos flux avec <span class="font-bold text-white block">clarté et prestige.</span></h2>
                <div class="w-12 h-[2px] bg-[#D4AF37] mt-6"></div>
            </div>

            <p class="text-[11px] text-emerald-400/40 relative z-10">© {{ date('Y') }} {{ config('app.name') }}. Edition Intégrale.</p>
        </div>

        <!-- Right Side: Laravel Breeze Form -->
<div class="md:col-span-7 p-12 md:p-16 flex flex-col justify-center items-center bg-white">
            <div class="mb-8 text-center md:text-left w-full">
                <h3 class="text-2xl font-bold text-[#0A2417]">Ravi de vous revoir</h3>
                <p class="text-sm text-slate-400 mt-1">Veuillez renseigner vos identifiants pour accéder aux registres.</p>
            </div>

            <div class="w-full max-w-xl mx-auto">
                <!-- Laravel Form Handler -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                <!-- Session Status / Errors -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Adresse Email Professionnelle</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        class="w-full px-4 py-3.5 rounded-xl border @error('email') border-rose-500 @else border-slate-200 @enderror focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] bg-slate-50/50 outline-none transition-all text-sm text-[#0A2417]" 
                        placeholder="nom@entreprise.com">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Mot de passe</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-[#D4AF37] hover:text-[#AA8722] font-medium transition-colors">Oublié ?</a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="w-full px-4 py-3.5 rounded-xl border @error('password') border-rose-500 @else border-slate-200 @enderror focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] bg-slate-50/50 outline-none transition-all text-sm text-[#0A2417]" 
                        placeholder="••••••••">
                    @error('password')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <button type="submit" class="w-full py-4 rounded-xl bg-[#0A2417] text-white font-semibold text-sm shadow-xl shadow-[#0A2417]/10 hover:bg-[#123A25] transition-all border border-transparent active:scale-[0.99]">
                        S'authentifier
                    </button>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex w-full justify-center py-4 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 font-semibold text-sm hover:bg-slate-100 transition-all">
                            S'inscrire
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>