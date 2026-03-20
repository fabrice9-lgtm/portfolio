<?php

use App\Http\Controllers\Admin\AdminProjectController;
use App\Http\Controllers\Admin\AdminSkillController;
use App\Http\Controllers\Admin\AdminReviewController; // Assure-toi d'avoir ce contrôleur pour l'admin
use App\Http\Controllers\Public\PublicController;
use App\Http\Controllers\Public\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROUTES PUBLIQUES (Accessibles par tous)
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/projets', [PublicController::class, 'projects'])->name('projects.index');
Route::get('/competences', [PublicController::class, 'skills'])->name('skills.index');

// Routes pour les Avis (Public)
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store'); // La ligne cruciale pour ton erreur !


/*
|--------------------------------------------------------------------------
| ROUTES ADMIN (Protégées par authentification)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard principal
    Route::get('/', function () {
        $projectCount = \App\Models\Project::count();
        $reviewCount = \App\Models\Review::count();
        $skillCount = \App\Models\Skill::count();
        return view('admin.dashboard', compact('projectCount', 'reviewCount', 'skillCount'));
    })->name('dashboard');

    // Gestion des ressources (CRUD complet)
    Route::resource('projects', AdminProjectController::class);
    Route::resource('skills', AdminSkillController::class);
    
    // Gestion des Avis côté Admin (pour pouvoir les supprimer si besoin)
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
});

/*
|--------------------------------------------------------------------------
| AUTHENTIFICATION (Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';