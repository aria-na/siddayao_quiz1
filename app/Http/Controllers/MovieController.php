<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View  // <-- Make sure (Request $request) is here
    {
        // 1. Get sort and order from the request, with defaults
        $sortColumn = $request->input('sort', 'created_at');
        $sortOrder = $request->input('order', 'desc');

        // 2. Whitelist allowed sort columns to be safe
        $allowedSorts = ['title', 'rating', 'created_at'];
        if (!in_array($sortColumn, $allowedSorts)) {
            $sortColumn = 'created_at'; // Default
        }

        // 3. Whitelist allowed sort orders
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc'; // Default
        }

        // 4. Get the movies with the applied sorting
        //    We replace Movie::all() with this
        $movies = Movie::orderBy($sortColumn, $sortOrder)->get();

        // 5. Pass the movies AND the sort parameters to the view
        return view('movies.index', [
            'movies' => $movies,
            'sortColumn' => $sortColumn, // Pass current sort
            'sortOrder' => $sortOrder,   // Pass current order
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create():View
    {
        return view('movies.create');
    }

    /**
     * Store a newly created resource in storage.
     */public function store(Request $request): RedirectResponse
    {
        // 1. Validate the data
        $validated = $request->validate([
            'title' => 'required|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required',
        ]);

        // 2. Create the movie
        // This uses the $fillable array we set up in the Movie model
        Movie::create($validated);

        // 3. Redirect back to the index page
        return redirect('/movies');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        // 1. Find the movie by its ID
        $movie = Movie::findOrFail($id);

        // 2. Return a new view and pass the movie to it
        return view('movies.show', [
            'movie' => $movie
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
       
    // 1. Find the movie by its ID
    $movie = Movie::findOrFail($id);

    // 2. Return the edit view and pass the movie to it
    return view('movies.edit', [
        'movie' => $movie
    ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        // 1. Validate the data (same rules as 'store')
        $validated = $request->validate([
            'title' => 'required|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required',
        ]);

        // 2. Find the movie you want to update
        $movie = Movie::findOrFail($id);

        // 3. Update the movie with the validated data
        $movie->update($validated);

        // 4. Redirect back to the movie's "show" page
        return redirect('/movies/' . $movie->id);
    }
    /**
     * Remove the specified resource from storage.
     */

    public function destroy(string $id): RedirectResponse
    {
        // 1. Find the movie you want to delete
        $movie = Movie::findOrFail($id);

        // 2. Delete it from the database
        $movie->delete();

        // 3. Redirect back to the index page
        return redirect('/movies');
    }
    }

