<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // Autoriser le remplissage de ces champs
    protected $fillable = [
        'title',
        'description',
        'image',
        'link'
    ];
}