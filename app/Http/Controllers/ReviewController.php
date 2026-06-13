<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // ─── INDEX ────────────────────────────────────────────────

    // Show all reviews (public)
    public function index()
    {
        $reviews = Review::with('user')
            ->latest()
            ->paginate(9);

        return view('reviews.index', compact('reviews'));
    }

    // ─── CREATE ───────────────────────────────────────────────

    // Show the create review form (auth only)
    public function create()
    {
        return view('reviews.create');
    }

    // Handle form submission
    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:100',
            'item_name' => 'required|string|max:100',
            'rating'    => 'required|integer|min:1|max:5',
            'body'      => 'required|string|min:10|max:2000',
        ]);

        Review::create([
            'user_id'   => Auth::id(),
            'title'     => $request->title,
            'item_name' => $request->item_name,
            'rating'    => $request->rating,
            'body'      => $request->body,
        ]);

        return redirect()->route('reviews.index')
            ->with('success', 'Your review has been posted!');
    }

    // ─── DELETE ───────────────────────────────────────────────

    // Delete own review
    public function destroy(Review $review)
    {
        // Only the author can delete
        if ($review->user_id !== Auth::id()) {
            abort(403);
        }

        $review->delete();

        return back()->with('success', 'Review deleted.');
    }
}
