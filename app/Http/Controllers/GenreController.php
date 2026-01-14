<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Load genres with games count
        $genres = Genre::withCount('games')
            ->orderBy('name')
            ->paginate(10);
            
        return view('admin.genres.index', compact('genres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.genres.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:genres',
            'description' => 'nullable|string',
        ]);
        
        Genre::create($validated);
        
        return redirect()->route('admin.genres.index')
            ->with('success', 'Genre created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Genre $genre)
    {
        // Load games count for display
        $genre->loadCount('games');
        return view('admin.genres.show', compact('genre'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Genre $genre)
    {
        return view('admin.genres.edit', compact('genre'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Genre $genre)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:genres,name,' . $genre->id,
            'description' => 'nullable|string',
        ]);
        
        $genre->update($validated);
        
        return redirect()->route('admin.genres.index')
            ->with('success', 'Genre updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Genre $genre)
    {
        // Check if genre has games before deleting
        if ($genre->games()->count() > 0) {
            return redirect()->route('admin.genres.index')
                ->with('error', 'Cannot delete "' . $genre->name . '" - it has ' . $genre->games()->count() . ' games. Delete the games first.');
        }
        
        $genreName = $genre->name;
        $genre->delete();
        
        return redirect()->route('admin.genres.index')
            ->with('success', 'Genre "' . $genreName . '" deleted successfully.');
    }
}