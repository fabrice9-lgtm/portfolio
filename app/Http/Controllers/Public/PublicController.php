<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;

class PublicController extends Controller
{
    public function home()
    {
        // On prend les 3 derniers projets pour la page d'accueil
        $projects = Project::latest()->take(3)->get();
return view('public.home', compact('projects'));
    }

    // Pour les projets
public function projects() {
    $projects = \App\Models\Project::all();
    return view('public.projects', compact('projects'));
}

// Pour les compétences (Ajoute cette fonction)
public function skills() {
    $skills = \App\Models\Skill::all(); // On récupère les compétences en BDD
    return view('public.skills', compact('skills')); 
}
}