<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reviews = Review::latest()->get();
 
        return view('reviews.index', ['reviews' => $reviews]);    
    }

    public function create()
    {
        return view('reviews.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'movie_title' => 'required|string|max:255',
            'star_rating' => 'required|integer|between:1,5',
            'review_content' => 'required|string',
        ]);
        Review::create($validatedData);
        return redirect()->route('reviews.index')->with('success', 'Review added successfully!');
    }
    

    
    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        
    }

    public function update(Request $request, string $id)
    {
        $review = Review::findOrFail($id);

        $validatedData = $request->validate([
            'movie_title' => 'required|string|max:255',
            'star_rating' => 'required|integer|between:1,5',
            'review_content' => 'required|string',
        ]);

        $review->update($validatedData);

        return redirect()->route('reviews.index')->with('success', 'Review updated successfully!');
    }

    
    public function destroy(string $id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return redirect()->route('reviews.index')->with('success', 'Review deleted successfully!');
    }
}
