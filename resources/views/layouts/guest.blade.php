<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Connexion') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 antialiased">
    <div class="min-h-screen flex flex-col justify-center items-center px-6">
        <div class="mb-8 text-center">
            <a href="/" class="text-4xl font-bold text-white uppercase tracking-tighter">
                FABRICE<span class="text-sky-500">.dev</span>
            </a>
        </div>

        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 overflow-hidden">
            @yield('content')
        </div>
    </div>
</body>
</html>