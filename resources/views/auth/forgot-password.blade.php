<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center">
            <div class="mx-auto w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-slate-900">Mot de passe oublié ?</h2>
            <p class="text-sm text-slate-500 mt-1">Saisissez votre email pour recevoir un lien de réinitialisation.</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <button type="submit" class="w-full py-3 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition-all active:scale-[0.97]">
                Envoyer le lien
            </button>

            <div class="text-center">
                <a href="{{ route('login') }}" class="text-sm text-slate-500 hover:text-indigo-600 transition-colors">Retour à la connexion</a>
            </div>
        </form>
    </div>
</x-guest-layout>
