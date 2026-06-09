<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Support\ActivityLogger;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ReviewController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:reviews.view', only: ['index', 'show']),
            new Middleware('permission:reviews.manage', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    public function index()
    {
        $reviews = Review::ordered()->paginate(20);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function create()
    {
        return view('admin.reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'reviewer_name' => 'required|string|max:255',
            'video_url' => 'nullable|url|max:500',
            'rating' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $review = Review::create($validated);
        ActivityLogger::log('review.created', $review, ['attributes' => $review->toArray()]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review created successfully.');
    }

    public function show(Review $review)
    {
        return view('admin.reviews.show', compact('review'));
    }

    public function edit(Review $review)
    {
        return view('admin.reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'reviewer_name' => 'required|string|max:255',
            'video_url' => 'nullable|url|max:500',
            'rating' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $before = $review->only(['title', 'description', 'reviewer_name', 'video_url', 'rating', 'is_active', 'sort_order']);
        $review->update($validated);
        ActivityLogger::log('review.updated', $review, ['before' => $before, 'after' => $review->only(['title', 'description', 'reviewer_name', 'video_url', 'rating', 'is_active', 'sort_order'])]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review updated successfully.');
    }

    public function destroy(Review $review)
    {
        $snapshot = $review->toArray();
        $review->delete();
        ActivityLogger::log('review.deleted', null, ['attributes' => $snapshot], $snapshot['title'] ?? null);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review deleted successfully.');
    }
}
