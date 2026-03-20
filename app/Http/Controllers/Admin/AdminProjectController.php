<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        // Point vers resources/views/admin/projects/index.blade.php
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        // Point vers resources/views/admin/projects/create.blade.php
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        // 1. On vérifie que les données sont correctes
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'nullable|url',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // 2. On gère l'image
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('projects', 'public');
        }

        // 3. On enregistre dans MySQL
        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,
            'image' => $imagePath,
        ]);

        // 4. On redirige vers la liste des projets
        return redirect()->route('admin.projects.index')->with('success', 'Projet ajouté avec succès !');
    }

    public function edit(Project $project)
        {
             // On retourne la vue du formulaire de modification en lui passant le projet
            return view('admin.projects.edit', compact('project'));
        }
    public function update(Request $request, Project $project)
        {
            $data = $request->validate([
                'title' => 'required',
                'description' => 'required',
                // tes autres validations...
            ]);
            $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Projet mis à jour !');
    }
}