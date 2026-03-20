<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Fabrice Dev') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-900 text-slate-200">
        <div class="min-h-screen flex flex-col">
            
            <nav class="bg-slate-900 border-b border-slate-800 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between h-20 items-center">
            
            <div class="flex-shrink-0">
                <a href="{{ route('home') }}" class="text-xl font-bold text-white tracking-tighter">
                    FABRICE<span class="text-sky-500 inline-block animate-float">.dev</span>
                </a>
            </div>

            <div class="flex items-center gap-2 sm:gap-6">
                <a href="{{ route('home') }}" 
                   class="text-sm sm:text-base px-3 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'text-sky-400 bg-sky-400/10' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                   Accueil
                </a>
                <a href="{{ route('projects.index') }}" 
                   class="text-sm sm:text-base px-3 py-2 rounded-lg transition {{ request()->routeIs('projects.*') ? 'text-sky-400 bg-sky-400/10' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                   Projets
                </a>
                <a href="{{ route('skills.index') }}" 
                   class="text-sm sm:text-base px-3 py-2 rounded-lg transition {{ request()->routeIs('skills.*') ? 'text-sky-400 bg-sky-400/10' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                   Skills
                </a>
                <a href="{{ route('reviews.index') }}" 
                   class="text-sm sm:text-base px-3 py-2 rounded-lg transition {{ request()->routeIs('reviews.*') ? 'text-sky-400 bg-sky-400/10' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                   Avis
                </a>

                <div class="h-6 w-[1px] bg-slate-700 mx-2"></div>

                @auth
                    <a href="{{ route('admin.dashboard') }}" 
                       class="text-sm bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-lg font-bold transition shadow-lg shadow-sky-500/20">
                        Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="text-sm text-slate-400 hover:text-white font-medium transition">
                        Connexion
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>

            <main class="flex-grow">
                @yield('content')
            </main>

            <footer class="bg-slate-950 border-t border-slate-900 py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
            
            <div class="text-slate-500 text-sm order-2 md:order-1">
                &copy; {{ date('Y') }} <span class="text-slate-300 font-medium">Fabrice Komla HOUNHANOU</span> — Fait avec Laravel & Tailwind
            </div>

            <div class="flex items-center gap-6 order-1 md:order-2">
                <a href="https://github.com/tissu9-lgtm" target="_blank" class="hover:scale-110 transition-transform">
                    <img src="https://cdn.simpleicons.org/github/white" alt="GitHub" class="w-7 h-7">
                </a>

                <a href="https://www.linkedin.com/in/fabricedev" target="_blank" class="hover:scale-110 transition-transform inline-block"rel="noopener noreferrer">
                    <img src="https://cdn.simpleicons.org/linkedin/0A66C2?viewbox=auto" alt="LinkedIn Icon" style="width: 28px; height: 28px;"class="block"onerror="this.src='https://img.icons8.com/color/48/linkedin.png'">
                </a>

                <a href="https://wa.me/22898645873" target="_blank" class="hover:scale-110 transition-transform">
                    <img src="https://cdn.simpleicons.org/whatsapp/25D366" alt="WhatsApp" class="w-7 h-7">
                </a>
                <a href="https://instagram.com/fa.brice8819" target="_blank" class="hover:scale-110 transition-transform">
                    <img src="https://cdn.simpleicons.org/instagram/E4405F" alt="Instagram" class="w-7 h-7">
                </a>
                <a href="https://www.tiktok.com/@fabricehounhanou9" target="_blank" class="hover:scale-110 transition-transform">
                    <img src="https://cdn.simpleicons.org/tiktok/white" alt="TikTok" class="w-7 h-7">
                </a>
            </div>

        </div>
    </div>
</footer>
        </div>
    </body>
</html>