@extends('layouts.app')

@section('content')
<section class="relative bg-slate-900 py-20 px-6 overflow-hidden">
    <div class="max-w-7xl mx-auto flex flex-col items-center text-center relative z-10">
        <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-4">
            Bonjour, je suis <span class="text-sky-500 inline-block animate-float">Fabrice Komla HOUNHANOU</span>
        </h1>
        <h2 class="text-2xl md:text-3xl font-semibold text-slate-300 mb-6">
            Développeur Web Full-Stack
        </h2>
        <p class="text-lg text-slate-400 max-w-2xl mb-10 leading-relaxed">
            Passionné par la création d'applications web modernes et performantes. Spécialisé en <strong class="text-white font-semibold">Laravel</strong> et <strong class="text-white font-semibold">PHP</strong>, j'aime transformer des idées complexes en solutions numériques simples et élégantes.
        </p>
        
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('projects.index') }}" 
               class="px-8 py-4 bg-sky-500 hover:bg-sky-600 text-white font-bold rounded-lg transition duration-300 shadow-lg shadow-sky-500/20">
                Voir mes projets
            </a>
        </div>
    </div>
    
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-sky-500/10 via-transparent to-transparent"></div>
</section>

<section class="bg-slate-900 py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-12">
            <h2 class="text-3xl font-bold text-white border-l-4 border-sky-500 pl-4">
                Derniers Projets
            </h2>
            <a href="{{ route('projects.index') }}" class="text-sky-400 hover:text-sky-300 font-medium">
                Voir tout →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($projects as $project)
                <div class="bg-slate-800 rounded-xl overflow-hidden border border-slate-700 hover:border-sky-500/50 transition duration-300 group">
                    <div class="relative overflow-hidden aspect-video">
    <img src="{{ asset('storage/' . $project->image) }}" 
     alt="{{ $project->title }}"
     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
</div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-white mb-2">{{ $project->title }}</h3>
                        <p class="text-slate-400 text-sm mb-4 line-clamp-2">
                            {{ $project->description }}
                        </p>
                        <a href="{{ route('projects.index') }}" class="inline-flex items-center text-sky-400 font-semibold hover:underline">
                            En savoir plus 
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection