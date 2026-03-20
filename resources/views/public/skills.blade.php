@extends('layouts.app')

@section('content')
<section class="max-w-5xl mx-auto px-4 py-16">
    <div class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">
            Expertise <span class="text-sky-500 inline-block animate-float">Technique</span>
        </h1>
        <p class="text-slate-400">Mes outils et langages de prédilection.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-800/20 p-8 rounded-3xl border border-slate-700/50 shadow-2xl">
        @foreach($skills as $skill)
           @php
    $name = strtolower(trim($skill->name));
    
    // On nettoie le nom de tout ce qui peut gêner
    $clean = str_replace([' ', 'langage', 'catégorie:', ':', '.', '++'], '', $name);

    $mappings = [
        // Langages & Web
        'java'          => 'java',
        'javascript'    => 'javascript',
        'js'            => 'javascript',
        'html5'         => 'html5',
        'html'          => 'html5',
        'css3'          => 'css3',
        'css'           => 'css3',
        'c'             => 'c',
        
        // Outils & IDE
        'netbeans'      => 'apachenetbeans',
        'eclipse'       => 'eclipseide',
        'visualstudio'  => 'visualstudio',
        'codevs'        => 'visualstudiocode',
        'vscode'        => 'visualstudiocode',
        'codeblocks'    => 'codeblocks',
        'git'           => 'git',
        'figma'         => 'figma',
        'notepad'       => 'notepadplusplus',
        'bloc-notes'    => 'notepadplusplus',
        
        // Concepts (Si pas de logo, on met une icône de code)
        'poo'           => 'codeforces', 
    ];

    $slug = $mappings[$clean] ?? $clean;
@endphp
            <div class="p-5 bg-slate-900/60 rounded-2xl border border-slate-700/50 hover:border-sky-500/50 transition-all group">
                <div class="flex items-center mb-5">
                    <div class="w-12 h-12 flex-shrink-0 bg-slate-800 rounded-xl p-2 mr-4 flex items-center justify-center group-hover:scale-110 transition-transform">
                        @php
    // Si c'est Java, on utilise une source imbattable
    if($slug == 'java') {
        $url = "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg";
    } else {
        $url = "https://cdn.simpleicons.org/{$slug}";
    }
@endphp

<img src="{{ $url }}" 
     alt="{{ $skill->name }}" 
     class="w-full h-full object-contain"
     onerror="this.src='https://cdn.simpleicons.org/codeigniter/FA4731'">
                    </div>

                    <div class="flex-grow flex items-center justify-between gap-3">
                        <span class="font-bold text-white uppercase text-sm shrink-0">{{ $skill->name }}</span>
                        <div class="flex-grow border-b border-dotted border-slate-700 mt-1"></div>
                        <span class="text-sky-400 font-mono font-bold text-sm">{{ $skill->level }}%</span>
                    </div>
                </div>

                <div class="h-2.5 bg-slate-950 rounded-full overflow-hidden p-[1px]">
                    <div class="h-full bg-gradient-to-r from-sky-600 to-sky-400 rounded-full transition-all duration-1000" 
                         style="width: {{ $skill->level }}%">
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection