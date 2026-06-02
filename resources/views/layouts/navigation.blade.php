<!-- Mobile overlay -->
<div id="sidebar-overlay" class="fixed inset-0 z-20 bg-black/40 backdrop-blur-sm lg:hidden hidden"></div>

<aside id="sidebar"
       class="fixed lg:static inset-y-0 left-0 z-30 flex flex-col w-64 h-full px-4 py-6 bg-slate-900 text-white border-r border-white/10 transition-transform duration-300 -translate-x-full lg:translate-x-0">

    <!-- Logo -->
    <div class="flex items-center gap-3 px-3 mb-8">
        <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-indigo-500/20 text-indigo-400">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
        </div>
        <span class="text-lg font-bold tracking-tight">StockMate</span>
    </div>

    <!-- Nav -->
    <nav class="flex flex-col flex-1 gap-1">
        @php
            $base = "flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 text-sm font-medium";
            $active = "bg-indigo-600 text-white shadow-lg shadow-indigo-600/20";
            $inactive = "text-slate-300 hover:bg-white/5 hover:text-white";
        @endphp

        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="{{ $base }}">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            {{ __('Dashboard') }}
        </x-nav-link>

        <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')" class="{{ $base }}">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            {{ __('Produits') }}
        </x-nav-link>

        <x-nav-link :href="route('suppliers.index')" :active="request()->routeIs('suppliers.*')" class="{{ $base }}">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="16" y1="8" x2="16" y2="8"/><line x1="8" y1="8" x2="8" y2="8"/><line x1="16" y1="16" x2="16" y2="16"/><line x1="8" y1="16" x2="8" y2="16"/><line x1="12" y1="12" x2="12" y2="12"/></svg>
            {{ __('Fournisseurs') }}
        </x-nav-link>

        <x-nav-link :href="route('movements.index')" :active="request()->routeIs('movements.*')" class="{{ $base }}">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" x2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" x2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg>
            {{ __('Mouvements') }}
        </x-nav-link>

        <div class="mt-4 mb-1 px-4">
            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest">Outils</span>
        </div>

        <a href="#" onclick="document.querySelector('#chatbot-toggle')?.click(); return false;"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" y1="16" x2="8" y2="16"/><line x1="16" y1="16" x2="16" y2="16"/></svg>
            {{ __('Assistant IA') }}
        </a>

    </nav>

    <!-- User -->
    <div class="pt-4 mt-4 border-t border-white/10">
        <a href="{{ route('profile.edit') }}" class="flex items-center w-full gap-3 p-2 rounded-xl transition-colors hover:bg-white/5">
            <div class="flex items-center justify-center w-9 h-9 font-semibold text-indigo-700 bg-indigo-100 rounded-full shrink-0 text-sm">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div class="flex flex-col text-left overflow-hidden min-w-0">
                <span class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</span>
                <span class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</span>
            </div>
        </a>

        <div class="mt-4 space-y-2">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-800 text-slate-100 hover:bg-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                <span class="text-sm font-medium">Mon profil</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 rounded-xl bg-red-500 text-white hover:bg-red-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                    <span class="text-sm font-medium">Déconnexion</span>
                </button>
            </form>
        </div>
    </div>
</aside>
