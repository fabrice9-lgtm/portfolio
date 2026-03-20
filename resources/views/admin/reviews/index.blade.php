@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8 border-b border-slate-800 pb-6">
        <h1 class="text-3xl font-bold text-white">Gestion des <span class="text-sky-500">Avis</span></h1>
        <p class="text-slate-400 text-sm mt-1">Consultez et modérez les messages laissés par vos visiteurs.</p>
    </div>

    <div class="space-y-4">
        @forelse($reviews as $review)
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 hover:border-slate-700 transition group shadow-lg">
                <div class="flex flex-col md:flex-row justify-between gap-4">
                    
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="h-8 w-8 rounded-full bg-sky-500/20 flex items-center justify-center text-sky-500 font-bold text-xs uppercase">
                                {{ substr($review->name, 0, 1) }}
                            </div>
                            <h3 class="text-white font-bold">{{ $review->name }}</h3>
                            <span class="text-slate-500 text-xs tracking-tighter">— {{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        
                        <p class="text-slate-300 text-sm leading-relaxed italic border-l-2 border-slate-800 pl-4 py-1">
                            "{{ $review->message }}"
                        </p>
                    </div>

                    <div class="flex items-center md:justify-end gap-2">
                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Supprimer définitivement cet avis ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-rose-500/10 text-rose-500 hover:bg-rose-500 hover:text-white rounded-xl transition text-sm font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Supprimer
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @empty
            <div class="text-center py-20 bg-slate-900/50 rounded-3xl border-2 border-dashed border-slate-800">
                <div class="text-slate-500 text-5xl mb-4 text-center justify-center flex">💬</div>
                <p class="text-slate-500 italic">Aucun message pour le moment.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection