<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::latest()->paginate(12);
        return view('review-left-sidebar', ['reviews' => $reviews]);
    }

    public function leftSidebar(): View
    {
        $reviews = Review::latest()->paginate(12);
        return view('review-left-sidebar', ['reviews' => $reviews]);
    }

    public function rightSidebar(): View
    {
        $reviews = Review::latest()->paginate(12);
        return view('review-right-sidebar', ['reviews' => $reviews]);
    }

    public function show(Review $review): View
    {
        return view('product-details-single-review', ['review' => $review]);
    }

    public function reviewHistory(): View
    {
        $reviews = Review::latest()->paginate(12);
        return view('product-details-review-history', ['reviews' => $reviews]);
    }
}
