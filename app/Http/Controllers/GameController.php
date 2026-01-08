<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Game::with(['genre', 'platform']);
        
        // Apply filters if provided
        if ($request->has('search')) {
            $query->search($request->search);
        }
        
        if ($request->has('genre')) {
            $query->where('genre_id', $request->genre);
        }
        
        if ($request->has('platform')) {
            $query->where('platform_id', $request->platform);
        }
        
        // For admin, sort by latest by default
        $sort = $request->get('sort', 'newest');
        $query->sortBy($sort);
        
        // Paginate results
        $games = $query->paginate(15);
        
        // Get all genres and platforms for filters
        $genres = Genre::all();
        $platforms = Platform::all();
        
        // Check if it's an admin request
        if (strpos($request->route()->getName(), 'admin.') === 0) {
            return view('admin.games.index', compact('games', 'genres', 'platforms', 'sort'));
        }
        
        return view('games.index', compact('games', 'genres', 'platforms', 'sort'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $genres = Genre::all();
        $platforms = Platform::all();
        
        return view('games.create', compact('genres', 'platforms'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'genre_id' => 'required|exists:genres,id',
            'platform_id' => 'required|exists:platforms,id',
            'price' => 'required|numeric|min:0',
            'release_year' => 'required|integer|min:1900|max:' . date('Y'),
            'developer' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
            'rating' => 'nullable|numeric|min:0|max:10',
            'stock_quantity' => 'required|integer|min:0',
            'is_featured' => 'boolean',
            'is_on_sale' => 'boolean',
            'sale_price' => 'nullable|numeric|min:0',
        ]);
        
        $game = Game::create($validated);
        
        return redirect()->route('games.show', $game->slug)
            ->with('success', 'Game created successfully!');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        // Increment view count
        $game->incrementViews();
        
        // Load with relationships
        $game->load(['genre', 'platform']);
        
        // Get related games
        $relatedGames = Game::where('genre_id', $game->genre_id)
            ->where('id', '!=', $game->id)
            ->with(['genre', 'platform'])
            ->take(4)
            ->get();
            
        return view('games.show', compact('game', 'relatedGames'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game)
    {
        $genres = Genre::all();
        $platforms = Platform::all();
        
        return view('games.edit', compact('game', 'genres', 'platforms'));
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'genre_id' => 'required|exists:genres,id',
            'platform_id' => 'required|exists:platforms,id',
            'price' => 'required|numeric|min:0',
            'release_year' => 'required|integer|min:1900|max:' . date('Y'),
            'developer' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
            'rating' => 'nullable|numeric|min:0|max:10',
            'stock_quantity' => 'required|integer|min:0',
            'is_featured' => 'boolean',
            'is_on_sale' => 'boolean',
            'sale_price' => 'nullable|numeric|min:0',
        ]);
        
        $game->update($validated);
        
        return redirect()->route('games.show', $game->slug)
            ->with('success', 'Game updated successfully!');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {
        $game->delete();
        
        return redirect()->route('games.index')
            ->with('success', 'Game deleted successfully!');
    }
    
    /**
     * Search games.
     */
    public function search(Request $request)
    {
        $search = $request->get('q');
        
        $games = Game::search($search)
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        return view('games.search', compact('games', 'search'));
    }
    
    /**
     * Display featured games.
     */
    public function featured()
    {
        $games = Game::featured()
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        return view('games.featured', compact('games'));
    }
    
    /**
     * Display games on sale.
     */
    public function onSale()
    {
        $games = Game::onSale()
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        return view('games.on-sale', compact('games'));
    }
    
    /**
     * Display games by genre.
     */
    public function byGenre(Genre $genre)
    {
        $games = $genre->games()
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        return view('games.by-genre', compact('games', 'genre'));
    }
    
    /**
     * Display games by platform.
     */
    public function byPlatform(Platform $platform)
    {
        $games = $platform->games()
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        return view('games.by-platform', compact('games', 'platform'));
    }
}