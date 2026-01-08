<?php

namespace App\Http\Controllers;

// Add this import
use App\Services\RawgApiService;
use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use Illuminate\Http\Request;
use App\Rules\GameExistsInApi;
use Illuminate\Support\Facades\Validator;

class GameController extends Controller
{
    /**
     * Display a listing of the games.
     */
    public function index(Request $request)
    {
        $query = Game::with(['genre', 'platform']);
        
        // Simple search
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        // Simple filter by genre
        if ($request->has('genre')) {
            $query->whereHas('genre', function($q) use ($request) {
                $q->where('slug', $request->genre);
            });
        }
        
        // Simple filter by platform
        if ($request->has('platform')) {
            $query->whereHas('platform', function($q) use ($request) {
                $q->where('slug', $request->platform);
            });
        }
        
        // Simple sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('title');
                break;
            case 'name_desc':
                $query->orderBy('title', 'desc');
                break;
            case 'oldest':
                $query->orderBy('release_year');
                break;
            default: // newest
                $query->orderBy('release_year', 'desc');
        }
        
        $games = $query->paginate(12);
        $genres = Genre::all();
        $platforms = Platform::all();
        
        return view('games.index', compact('games', 'genres', 'platforms', 'sort'));
    }

    /**
     * Show the form for creating a new game.
     */
    public function create(Request $request)
    {
        $genres = Genre::all();
        $platforms = Platform::all();
        
        // Get API suggestions if search term provided
        $suggestions = [];
        $searchTitle = $request->get('search_title');
        
        if ($searchTitle) {
            $apiService = new RawgApiService();
            $suggestions = $apiService->getGameSuggestions($searchTitle);
        }
        
        return view('admin.games.create', compact('genres', 'platforms', 'suggestions', 'searchTitle'));
    }

    /**
     * Store a newly created game.
     */
    public function store(Request $request)
    {
        // Basic validation - keep it simple first
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:games,title',
            'description' => 'required|string|min:10',
            'genre_id' => 'required|exists:genres,id',
            'platform_id' => 'required|exists:platforms,id',
            'price' => 'required|numeric|min:0.99|max:999.99',
            'release_year' => 'required|integer|min:1980|max:' . date('Y'),
            'developer' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
            'rating' => 'nullable|numeric|min:0|max:10',
            'stock_quantity' => 'required|integer|min:0|max:10000',
            'sale_price' => 'nullable|numeric|min:0',
        ]);
             
        // Manually create the game - NOT using mass assignment
        $game = new Game();
        $game->title = $validated['title'];
        $game->description = $validated['description'];
        $game->genre_id = $validated['genre_id'];
        $game->platform_id = $validated['platform_id'];
        $game->price = $validated['price'];
        $game->release_year = $validated['release_year'];
        $game->developer = $validated['developer'];
        $game->publisher = $validated['publisher'] ?? null;
        $game->image_url = $validated['image_url'] ?? null;
        $game->rating = $validated['rating'] ?? 0;
        $game->stock_quantity = $validated['stock_quantity'];
        
        // Handle checkboxes
        $game->is_featured = $request->has('is_featured');
        $game->is_on_sale = $request->has('is_on_sale');
        $game->sale_price = $validated['sale_price'] ?? null;
        
        // Set defaults
        $game->views = 0;
        
        try {
            $game->save();
            \Log::info('✅ Game saved successfully! ID: ' . $game->id);
            
            return redirect()->route('games.show', $game->slug)
                ->with('success', 'Game created successfully!')
                ->with('debug', 'Game ID: ' . $game->id);
                
        } catch (\Exception $e) {
            \Log::error('❌ Game save failed: ' . $e->getMessage());
            \Log::error('Trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->withErrors(['error' => 'Failed to save game: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified game.
     */
    public function show(Game $game)
    {
        $game->load(['genre', 'platform']);
        return view('games.show', compact('game'));
    }

    /**
     * Show the form for editing a game.
     */
    public function edit(Game $game)
    {
        $genres = Genre::all();
        $platforms = Platform::all();
        return view('admin.games.edit', compact('game', 'genres', 'platforms'));
    }

    /**
     * Update the specified game.
     */
    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                'unique:games,title,' . $game->id,
            ],
            'description' => 'required|string|min:10',
            'genre_id' => 'required|exists:genres,id',
            'platform_id' => 'required|exists:platforms,id',
            'price' => 'required|numeric|min:0.99|max:999.99',
            'release_year' => 'required|integer|min:1980|max:' . (date('Y') + 2),
            'developer' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
            'rating' => 'nullable|numeric|min:0|max:10',
            'stock_quantity' => 'required|integer|min:0|max:10000',
            'is_featured' => 'sometimes|boolean',  // Use 'sometimes' for checkboxes
            'is_on_sale' => 'sometimes|boolean',
            'sale_price' => 'nullable|numeric|min:0|max:' . $request->price,
        ]);
        
        // Handle checkbox fields (they don't send when unchecked)
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_on_sale'] = $request->has('is_on_sale');
        
        // Update the game
        $updated = $game->update($validated);

        if ($updated) {
            return redirect()->route('games.show', $game->slug)
                ->with('success', 'Game updated successfully!');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to update game. Please try again.')
                ->withInput();
        }
    }

    /**
     * Remove the specified game.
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
        return $this->index($request);
    }

    /**
     * Show featured games.
     */
    public function featured()
    {
        $games = Game::where('is_featured', true)
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        $genres = Genre::all();
        $platforms = Platform::all();
        
        return view('games.index', [
            'games' => $games,
            'genres' => $genres,
            'platforms' => $platforms,
            'sort' => 'newest'
        ]);
    }

    /**
     * Show games on sale.
     */
    public function onSale()
    {
        $games = Game::where('is_on_sale', true)
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        $genres = Genre::all();
        $platforms = Platform::all();
        
        return view('games.index', [
            'games' => $games,
            'genres' => $genres,
            'platforms' => $platforms,
            'sort' => 'newest'
        ]);
    }

    /**
     * Show games by genre.
     */
    public function byGenre(Genre $genre)
    {
        $games = $genre->games()
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        $genres = Genre::all();
        $platforms = Platform::all();
        
        return view('games.index', [
            'games' => $games,
            'genres' => $genres,
            'platforms' => $platforms,
            'sort' => 'newest'
        ]);
    }

    /**
     * Show games by platform.
     */
    public function byPlatform(Platform $platform)
    {
        $games = $platform->games()
            ->with(['genre', 'platform'])
            ->paginate(12);
            
        $genres = Genre::all();
        $platforms = Platform::all();
        
        return view('games.index', [
            'games' => $games,
            'genres' => $genres,
            'platforms' => $platforms,
            'sort' => 'newest'
        ]);
    }
}