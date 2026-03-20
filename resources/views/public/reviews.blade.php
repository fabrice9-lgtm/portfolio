@extends('layouts.app')

@section('content')
<section class="max-w-7xl mx-auto px-4 py-16">
    <div class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">
            Laissez un <span class="text-sky-500 inline-block animate-float">message</span>
        </h1>
        <p class="text-slate-400 max-w-xl mx-auto">
            Un projet en tête ou simplement envie de laisser un témoignage ? Je serais ravi de vous lire.
        </p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        
        <div class="bg-slate-800 p-8 rounded-3xl border border-slate-700 shadow-xl">
            <h3 class="text-xl font-bold text-white mb-8 flex items-center gap-2">
                <span class="text-sky-500 text-2xl">#</span>  Me contacter
            </h3>
            
            <form action="{{ route('reviews.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Votre Nom</label>
                    <input type="text" name="name" required placeholder="Ex: Jean Dupont" 
                           class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-sky-500 focus:border-transparent outline-none transition">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Message</label>
                    <textarea name="message" rows="5" required placeholder="Votre message..." 
                              class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-sky-500 focus:border-transparent outline-none transition resize-none"></textarea>
                </div>

                <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-sky-500/20 transition-all active:scale-95">
                    Envoyer mon message
                </button>
            </form>
        </div>

        <div class="space-y-6">
            <h3 class="text-xl font-bold text-white mb-8 flex items-center gap-2">
                <span class="text-sky-500 text-2xl">#</span> Témoignages
            </h3>
            
            <div class="space-y-6 max-h-[600px] overflow-y-auto pr-4 custom-scrollbar">
                @forelse($reviews as $review)
                    <div class="bg-slate-800/40 p-6 rounded-2xl border border-slate-700 relative group transition-hover">
                        <div class="text-4xl text-slate-700 absolute top-4 right-6 font-serif group-hover:text-sky-500/20 transition">"</div>
                        <p class="text-slate-300 leading-relaxed mb-4 italic italic">
                            {{ $review->message }}
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="h-1 w-8 bg-sky-500 rounded-full"></div>
                            <span class="text-sky-400 font-bold text-xs uppercase tracking-widest">{{ $review->name }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 border-2 border-dashed border-slate-800 rounded-2xl">
                        <p class="text-slate-600 italic">Aucun avis pour le moment...</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection