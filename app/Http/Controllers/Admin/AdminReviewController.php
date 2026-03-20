<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class AdminReviewController extends Controller
{
    public function index() {
        $reviews = Review::latest()->get(); // Les plus récents en premier
        return view('admin.reviews.index', compact('reviews'));
    }

    public function destroy(Review $review) {
        $review->delete();
        return back();
    }
}