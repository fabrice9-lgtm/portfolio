<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::latest()->get();
        // Point vers resources/views/public/reviews.blade.php
        return view('public.reviews', ['reviews' => \App\Models\Review::all()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Review::create($request->only('name', 'message'));

        return back()->with('success', 'Merci pour votre message !');
    }
}