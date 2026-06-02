<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center">
            <div class="mx-auto w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-slate-900">Vérification email</h2>
            <p class="text-sm text-slate-500 mt-1">Merci de vous être inscrit ! Vérifiez votre email pour activer votre compte.</p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-medium">
                Un nouveau lien de vérification a été envoyé à votre adresse email.
            </div>
        @endif

        <div class="flex items-center justify-between gap-4 pt-2">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition-all active:scale-[0.97]">
                    Renvoyer l'email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                    Se déconnecter
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
