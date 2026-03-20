<div class="bg-slate-800/50 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex justify-between items-center text-sm">
        <div class="text-slate-400 italic">
            Connecté en tant que : <span class="text-sky-400 font-medium">{{ Auth::user()->name }}</span>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-rose-400 hover:text-rose-300 font-semibold transition">
                🚪 Déconnexion
            </button>
        </form>
    </div>
</div>