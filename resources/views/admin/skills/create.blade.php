@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('admin.skills.index') }}" class="text-slate-400 hover:text-white font-medium flex items-center gap-2 transition group text-sm">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Retour à la liste
        </a>
        <h1 class="text-3xl font-bold text-white mt-4 tracking-tight">Nouvelle <span class="text-sky-500">Compétence</span></h1>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 text-sky-500/5 rotate-12">
            <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>

        <form action="{{ route('admin.skills.store') }}" method="POST" class="relative z-10 space-y-6">
            @csrf
            
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2 uppercase tracking-widest">Nom de la technologie</label>
                <input type="text" name="name" required placeholder="ex: Laravel, Tailwind CSS, Docker..." 
                       class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-sky-500 outline-none transition placeholder:text-slate-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2 uppercase tracking-widest">Niveau de maîtrise (0-100%)</label>
                <div class="relative">
                    <input type="number" name="level" min="0" max="100" required placeholder="85" 
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-sky-500 outline-none transition placeholder:text-slate-600 pr-12">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 font-bold">%</span>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-white font-extrabold py-4 rounded-xl transition shadow-lg shadow-sky-500/20 active:scale-[0.98] uppercase tracking-widest text-xs">
                    ⚡ Enregistrer la compétence
                </button>
            </div>
        </form>
    </div>
</div>
@endsection