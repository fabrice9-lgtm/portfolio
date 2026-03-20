@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-white tracking-tight">Tableau de <span class="text-sky-500">Bord</span></h1>
        <p class="text-slate-400 mt-2 text-sm">Bienvenue, {{ Auth::user()->name }}. Voici l'état actuel de votre portfolio.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 text-sky-500/10 group-hover:scale-110 transition duration-500">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
            </div>
            <h3 class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-1">Projets</h3>
            <p class="text-4xl font-black text-white">{{ $projectCount }}</p>
            <a href="{{ route('admin.projects.index') }}" class="text-sky-400 text-xs mt-4 inline-block hover:underline font-bold">Gérer les projets →</a>
        </div>

        <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 text-amber-500/10 group-hover:scale-110 transition duration-500">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h3 class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-1">Skills</h3>
            <p class="text-4xl font-black text-white">{{ $skillCount }}</p>
            <a href="{{ route('admin.skills.index') }}" class="text-amber-500 text-xs mt-4 inline-block hover:underline font-bold">Voir mes skills →</a>
        </div>

        <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 text-emerald-500/10 group-hover:scale-110 transition duration-500">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
            </div>
            <h3 class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-1">Avis Visiteurs</h3>
            <p class="text-4xl font-black text-white">{{ $reviewCount }}</p>
            <a href="{{ route('admin.reviews.index') }}" class="text-emerald-500 text-xs mt-4 inline-block hover:underline font-bold">Lire les messages →</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-slate-900/50 border border-slate-800 border-dashed rounded-3xl p-8 flex flex-col items-center justify-center text-center">
            <div class="h-12 w-12 bg-sky-500/20 rounded-full flex items-center justify-center text-sky-500 mb-4 font-bold text-xl">+</div>
            <h4 class="text-white font-bold mb-2">Besoin d'ajouter un projet ?</h4>
            <p class="text-slate-500 text-sm mb-6">Mettez à jour votre portfolio avec vos dernières créations.</p>
            <a href="{{ route('admin.projects.create') }}" class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-white rounded-xl transition text-sm font-bold">Nouveau projet</a>
        </div>
    </div>
</div>
@endsection