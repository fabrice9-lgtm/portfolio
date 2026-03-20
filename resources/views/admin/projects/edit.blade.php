@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-16 text-white">
    <h1 class="text-3xl font-bold mb-8">Modifier le projet : {{ $project->title }}</h1>

    <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="space-y-6 bg-slate-800/50 p-8 rounded-2xl border border-slate-700">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-2 text-sm font-medium">Titre du projet</label>
            <input type="text" name="title" value="{{ old('title', $project->title) }}" 
                   class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2.5 focus:ring-sky-500 focus:border-sky-500 text-white">
        </div>

        <div>
            <label class="block mb-2 text-sm font-medium">Description</label>
            <textarea name="description" rows="4" 
                      class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2.5 focus:ring-sky-500 focus:border-sky-500 text-white">{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                Mettre à jour
            </button>
            <a href="{{ route('admin.projects.index') }}" class="bg-slate-700 hover:bg-slate-600 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection