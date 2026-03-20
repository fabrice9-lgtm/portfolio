@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('admin.projects.index') }}" class="text-sky-500 hover:text-sky-400 font-medium flex items-center gap-2 transition group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Retour à la liste
        </a>
        <h1 class="text-3xl font-bold text-white mt-4 tracking-tight">Ajouter un <span class="text-sky-500">Projet</span></h1>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">
        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-bold text-slate-400 mb-2 uppercase tracking-wide">Titre du Projet</label>
                <input type="text" name="title" required placeholder="Ex: E-commerce Laravel" 
                       class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-sky-500 outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-400 mb-2 uppercase tracking-wide">Description</label>
                <textarea name="description" rows="4" required placeholder="Décrivez le projet..." 
                          class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-sky-500 outline-none transition resize-none"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-400 mb-2 uppercase tracking-wide">Image principale</label>
                    <div class="relative group">
                        <input type="file" name="image" required 
                               class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-800 file:text-slate-300 hover:file:bg-sky-500 hover:file:text-white cursor-pointer transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-400 mb-2 uppercase tracking-wide">Lien (URL)</label>
                    <input type="url" name="link" placeholder="https://github.com/..." 
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-sky-500 outline-none transition">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-white font-extrabold py-4 rounded-xl transition shadow-lg shadow-sky-500/20 active:scale-95 uppercase tracking-widest text-sm">
                    🚀 Publier le projet
                </button>
            </div>
        </form>
    </div>
</div>
@endsection