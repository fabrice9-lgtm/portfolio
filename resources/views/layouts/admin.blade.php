<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | FABRICE.dev</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-950 text-slate-200 antialiased" x-data="{ open: false }">
    
    <div class="min-h-screen flex flex-col">
        <nav class="bg-slate-900 border-b border-slate-800 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    
                    <div class="flex items-center gap-4">
                        <button @click="open = !open" class="md:hidden p-2 rounded-lg text-slate-400 hover:bg-slate-800">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                                <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>

                        <div class="text-xl font-bold text-white italic shrink-0">
                            PORTFOLIO<span class="text-sky-500">.admin</span>
                        </div>
                        
                        <ul class="hidden md:flex gap-6 ml-8">
                            <li><a href="{{ route('admin.dashboard') }}" class="hover:text-sky-400 transition {{ request()->routeIs('admin.dashboard') ? 'text-sky-400' : '' }}">📊 Dashboard</a></li>
                            <li><a href="{{ route('admin.projects.index') }}" class="hover:text-sky-400 transition {{ request()->routeIs('admin.projects.*') ? 'text-sky-400' : '' }}">📁 Projets</a></li>
                            <li><a href="{{ route('admin.skills.index') }}" class="hover:text-sky-400 transition {{ request()->routeIs('admin.skills.*') ? 'text-sky-400' : '' }}">⚡ Compétences</a></li>
                            <li><a href="{{ route('admin.reviews.index') }}" class="hover:text-sky-400 transition {{ request()->routeIs('admin.reviews.*') ? 'text-sky-400' : '' }}">💬 Avis</a></li>
                        </ul>
                    </div>
                    
                    <div class="hidden sm:block">
                        <a href="{{ route('home') }}" class="text-sm text-slate-400 hover:text-white transition">Voir le site →</a>
                    </div>
                </div>
            </div>

            <div x-show="open" x-transition class="md:hidden bg-slate-900 border-t border-slate-800 px-4 py-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block p-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'text-sky-400 bg-slate-800' : '' }}">📊 Dashboard</a>
                <a href="{{ route('admin.projects.index') }}" class="block p-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.projects.*') ? 'text-sky-400 bg-slate-800' : '' }}">📁 Projets</a>
                <a href="{{ route('admin.skills.index') }}" class="block p-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.skills.*') ? 'text-sky-400 bg-slate-800' : '' }}">⚡ Compétences</a>
                <a href="{{ route('admin.reviews.index') }}" class="block p-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('admin.reviews.*') ? 'text-sky-400 bg-slate-800' : '' }}">💬 Avis</a>
                <hr class="border-slate-800 my-2">
                <a href="{{ route('home') }}" class="block p-2 text-slate-400">Voir le site →</a>
            </div>
        </nav>

        <main class="flex-1 py-6 md:py-10 px-2 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto bg-slate-900 border border-slate-800 rounded-xl p-4 md:p-6 shadow-lg">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>