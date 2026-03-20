@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 border-b border-slate-800 pb-6">
        <div>
            <h1 class="text-3xl font-bold text-white">Mes <span class="text-sky-500">Compétences</span></h1>
            <p class="text-slate-400 text-sm mt-1">Liste de vos acquis techniques et niveaux de maîtrise.</p>
        </div>
        <a href="{{ route('admin.skills.create') }}" 
   class="inline-flex items-center justify-center px-5 py-3 bg-sky-500 hover:bg-sky-600 text-white font-bold rounded-xl transition shadow-lg shadow-sky-500/20 active:scale-95 gap-2 text-sm uppercase tracking-wider">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
    </svg>
    Ajouter une compétence
</a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-950/50 border-b border-slate-800">
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Technologie</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Niveau de maîtrise</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($skills as $skill)
                <tr class="hover:bg-slate-800/30 transition group">
                    <td class="px-6 py-4 font-bold text-white uppercase tracking-tight text-sm">
                        {{ $skill->name }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <div class="flex-1 max-w-[200px] bg-slate-950 h-2 rounded-full overflow-hidden border border-slate-800">
                                <div class="bg-gradient-to-r from-sky-600 to-sky-400 h-full rounded-full transition-all duration-1000 shadow-[0_0_8px_rgba(56,189,248,0.4)]" 
                                     style="width: {{ $skill->level }}%"></div>
                            </div>
                            <span class="text-sky-400 font-mono text-xs font-bold">{{ $skill->level }}%</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Supprimer cette compétence ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 bg-rose-500/10 text-rose-500 hover:bg-rose-500 hover:text-white rounded-lg transition-all shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-12 text-center text-slate-500 italic">
                        Aucune compétence trouvée pour le moment.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection