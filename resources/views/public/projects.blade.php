@extends('layouts.app')

@section('content')
<section class="max-w-7xl mx-auto px-4 py-16">
    <div class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">
            Mes <span class="text-sky-500 inline-block animate-float">Realisation</span>
        </h1>
        <p class="text-slate-400 max-w-2xl mx-auto">
            Découvrez les projets sur lesquels j'ai travaillé, du backend pur aux applications fullstack.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($projects as $project)
            <div class="bg-slate-800 rounded-2xl overflow-hidden border border-slate-700 hover:border-sky-500/50 transition-all duration-300 group shadow-lg">
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ asset('storage/' . $project->image) }}" 
     alt="{{ $project->title }}"
     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-4 left-4 bg-sky-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                        {{ $project->created_at->format('M Y') }}
                    </div>
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-bold text-white mb-3">{{ $project->title }}</h3>
                    <p class="text-slate-400 text-sm mb-6 leading-relaxed line-clamp-3">
                        {{ $project->description }}
                    </p>
                    
                    <div class="flex items-center gap-4">
                        @if($project->link)
                            <a href="{{ $project->link }}" target="_blank" 
                               class="text-xs font-bold uppercase tracking-wider text-sky-400 hover:text-white transition">
                                Demo Live
                            </a>
                        @endif
                        <a href="#" class="text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-white transition">
                            Code Source
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20 bg-slate-800/50 rounded-3xl border-2 border-dashed border-slate-700">
                <p class="text-slate-500">Aucun projet n'a encore été ajouté.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection